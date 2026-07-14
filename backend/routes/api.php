<?php

use Illuminate\Support\Facades\Route;

// 预留 JSON API（前后端分离时可扩展）
Route::get('/ping', fn () => ['ok' => true, 'app' => 'czedu-portal']);
