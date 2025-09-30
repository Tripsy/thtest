<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

use ThinkHuge\Enums\ContentType;
use ThinkHuge\Enums\HttpStatus;

class Response
{
    private string $content;
    private HttpStatus $statusCode;
    private array $headers;
    private ContentType $contentType;

    public function __construct(string $content = '', HttpStatus $statusCode = HttpStatus::OK, array $headers = [])
    {
        $this->content = $content;
        $this->statusCode = $statusCode;
        $this->headers = $headers;
        $this->contentType = ContentType::HTML; // Default value
    }

    public function setContent($content): self
    {
        $this->content = $content;

        return $this;
    }

    public function setStatusCode($code): self
    {
        $this->statusCode = $code;

        return $this;
    }

    public function setHeader($name, $value): self
    {
        $this->headers[$name] = $value;

        return $this;
    }

    /**
     * @description Set multiple headers
     *
     * @param array<string, string> $headers
     */
    public function withHeaders(array $headers): self
    {
        $this->headers = array_merge($this->headers, $headers);

        return $this;
    }

    /**
     * @description Set CORS headers
     *
     * @param string $origin
     * @param string $methods
     * @param string $headers
     * @return Response
     */
    public function cors(string $origin = '*', string $methods = 'GET, POST, PUT, DELETE, OPTIONS', string $headers = 'Content-Type, Authorization'): self
    {
        $this->withHeaders([
             'Access-Control-Allow-Origin' => $origin,
             'Access-Control-Allow-Methods' => $methods,
             'Access-Control-Allow-Headers' => $headers,
         ]);

        return $this;
    }

    public function isJson(array $data): self
    {
        $this->contentType = ContentType::JSON;

        $this->setHeader('Content-Type', $this->contentType->value);
        $this->setContent(json_encode($data));

        return $this;
    }

    public function isHtml(string $content): self
    {
        $this->contentType = ContentType::HTML;

        $this->setHeader('Content-Type', $this->contentType->value);
        $this->setContent($content);

        return $this;
    }

    public function isRedirect($url): self
    {
        $this->contentType = ContentType::TEXT;

        $this->setHeader('Location', $url);
        $this->setContent(''); // No content for redirects

        return $this;
    }

    /**
     * @throws \Exception
     */
    private function content(): void
    {
        echo match ($this->contentType) {
            ContentType::JSON => json_encode($this->content),
            ContentType::HTML, ContentType::TEXT => $this->content,
            default => throw new \Exception('Not implemented (eg: ' . $this->contentType->value . ')'),
        };
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function output(): void
    {
        http_response_code($this->statusCode->value);

        // Set headers
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        // Set default Content-Type if not set
        if (!isset($this->headers['Content-Type'])) {
            header("Content-Type: {$this->contentType->value}");
        }

        // Output content
        $this->content();

        exit;
    }

    /**
     * @description Create a new Response instance
     * @throws \Exception
     *
     * @example Response::create('Hello World', HttpStatus::OK);
     * @example
     *  ```
     *  $response = Response::create()
     *      ->isJson(['user' => $userData])
     *      ->setStatusCode(HttpStatus::CREATED)
     *      ->withHeaders(['X-Custom-Header' => 'value'])
     *      ->cors()
     *      ->output();
     *  ```
     */
    public static function create(string $content = '', HttpStatus $statusCode = HttpStatus::OK): self
    {
        return new self($content, $statusCode);
    }

    /**
     * @example Response::json(['foo' => 'bar'], HttpStatus::OK);
     *
     * @throws \Exception
     */
    public static function json(array $data, HttpStatus $statusCode = HttpStatus::OK): self
    {
        return self::create()->isJson($data)->setStatusCode($statusCode);
    }

    /**
     * @example Response::html('<h1>Lorem ipsum</h1>', HttpStatus::OK);
     *
     * @throws \Exception
     */
    public static function html(string $content, HttpStatus $statusCode = HttpStatus::OK): self
    {
        return self::create()->isHtml($content)->setStatusCode($statusCode);
    }

    /**
     * @example Response::redirect('https://example.com', HttpStatus::FOUND);
     *
     * @throws \Exception
     */
    public static function redirect(string $url, HttpStatus $statusCode = HttpStatus::FOUND): self
    {
        return self::create()->isRedirect($url)->setStatusCode($statusCode);
    }
}
