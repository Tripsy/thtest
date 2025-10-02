<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\ApiResponseData;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\Validator;
use ThinkHuge\Enums\HttpStatus;
use ThinkHuge\Enums\UserRole;
use ThinkHuge\Models\UserModel;
use ThinkHuge\Policies\UserPolicy;

class UserApiController
{
    public function create(Request $request): Response
    {
        $policy = new UserPolicy($request->getUser());

        $policy->create();

        $requestData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'password_confirm' => $request->input('password_confirm'),
        ];

        if ($policy->isAdmin()) {
            $requestData['role'] = $request->input('role');
        }

        $responseData = ApiResponseData::create();

        $validator = Validator::make($requestData)
            ->required('name')
            ->required('email')
            ->email('email')
            ->password('password')
            ->match('password', 'password_confirm');

        if ($policy->isAdmin()) {
            $validator->inArray('role', UserRole::values());
        }

        if ($validator->fails()) {
            $responseData->errors($validator->errors());

            return Response::json($responseData(), HttpStatus::BAD_REQUEST);
        }

        $userModel = new UserModel();

        $user = $userModel->rawSelectFirst('
            SELECT 
                id
            FROM ' . $userModel->getTable() . ' 
            WHERE 
                email = :email', [
            'email' => $requestData['email']
        ]);

        if (!empty($user)) {
            $responseData->errors(['email' => 'An user with this email already exists']);

            return Response::json($responseData(), HttpStatus::BAD_REQUEST);
        }

        try {
            $userModel->email = $requestData['email'];
            $userModel->name = $requestData['name'];
            $userModel->password = $requestData['password'];
            $userModel->role = $requestData['role'] ?? UserRole::CLIENT->value;
            $userModel->save();

            $responseData->message('User created successfully');
            $responseData->success(true);
            $responseData->data([
                'id' => $userModel->id,
                'email' => $userModel->email,
                'name' => $userModel->name,
                'urlUserView' => url('user.view', ['id' => $userModel->id]),
            ]);

            return Response::json($responseData(), HttpStatus::OK);
        } catch (\Exception $e) {
            $responseData->message($e->getMessage());

            return Response::json($responseData(), HttpStatus::INTERNAL_SERVER_ERROR);
        }
    }

    public function find(Request $request): Response
    {
        $policy = new UserPolicy($request->getUser());

        $policy->find();

        $queryName = $request->get('name');

        if (strlen($queryName) < 2) {
            return Response::json([], HttpStatus::OK);
        }

        $results = (new UserModel())->autoComplete($queryName);

        return Response::json($results, HttpStatus::OK);
    }

    //    public function read(int $id)
    //    {
    //    }
    //
    //    public function update(int $id)
    //    {
    //    }
    //
    //    public function delete(int $id)
    //    {
    //    }
}
