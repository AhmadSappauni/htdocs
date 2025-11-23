<?php

require_once __DIR__ . '/../../core/ApiClient.php';

class UserController {
    private $apiClient;

    public function __construct() {
        $this->apiClient = new ApiClient("https://reqres.in/api/");
    }

    public function index(): bool|string {
        return $this->apiClient->get("users");
    }

    public function show($id): bool|string {
        return $this->apiClient->get("users/" . $id);
    }
}
