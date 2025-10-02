<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\ApiResponseData;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\Validator;
use ThinkHuge\Enums\Currency;
use ThinkHuge\Enums\HttpStatus;
use ThinkHuge\Enums\TransactionType;
use ThinkHuge\Enums\UserRole;
use ThinkHuge\Exceptions\PolicyException;
use ThinkHuge\Models\BalanceModel;
use ThinkHuge\Policies\BalancePolicy;

class BalanceApiController
{
    /**
     * @throws PolicyException
     */
    public function create(Request $request): Response
    {
        $policy = new BalancePolicy($request->getUser());

        $policy->create();

        $requestData = [
            'user_id' => $request->input('user_id'),
            'amount' => $request->input('amount'),
            'currency' => $request->input('currency'),
            'reference' => $request->input('reference'),
        ];

        $responseData = ApiResponseData::create();

        $validator = Validator::make($requestData)
            ->id('user_id', 'user not selected')
            ->numeric('amount')
            ->check('amount', $requestData['amount'] != 0, 'amount must be greater than 0')
            ->inArray('currency', Currency::values())
            ->required('reference');

        if ($validator->fails()) {
            $responseData->errors($validator->errors());

            return Response::json($responseData(), HttpStatus::BAD_REQUEST);
        }

        $balanceModel = new BalanceModel();

        try {
            $balanceModel->user_id = (int) $requestData['user_id'];
            $balanceModel->amount = (float) ($requestData['amount']);
            $balanceModel->transaction_type = $requestData['amount'] < 0 ? TransactionType::DEBIT->value : TransactionType::CREDIT->value;
            $balanceModel->currency = Currency::tryFrom($requestData['currency'])->value;
            $balanceModel->reference = $requestData['reference'];
            $balanceModel->save();

            $responseData->message('Balance set successfully');
            $responseData->success(true);
            $responseData->data([
                'id' => $balanceModel->id,
                'amount' => $balanceModel->amount,
                'transaction_type' => $balanceModel->transaction_type,
                'currency' => $balanceModel->currency,
            ]);

            return Response::json($responseData(), HttpStatus::OK);
        } catch (\Exception $e) {
            $responseData->message($e->getMessage());

            return Response::json($responseData(), HttpStatus::INTERNAL_SERVER_ERROR);
        }
    }
}
