<?php

// Only the rules this store uses. Anything missing falls back to English.
return [
    'alpha_dash' => ':attribute 只能包含字母、数字、短横线和下划线。',
    'array' => ':attribute 必须是列表。',
    'between' => ['numeric' => ':attribute 必须介于 :min 和 :max 之间。'],
    'boolean' => ':attribute 必须为是或否。',
    'date_format' => ':attribute 的格式必须为 :format。',
    'email' => ':attribute 必须是有效的邮箱地址。',
    'exists' => '所选的 :attribute 不存在。',
    'file' => ':attribute 必须是文件。',
    'gt' => ['numeric' => ':attribute 必须大于 :value。'],
    'image' => ':attribute 必须是图片。',
    'in' => '所选的 :attribute 无效。',
    'integer' => ':attribute 必须是整数。',
    'max' => [
        'array' => ':attribute 最多 :max 项。',
        'file' => ':attribute 不能超过 :max KB。',
        'numeric' => ':attribute 不能大于 :max。',
        'string' => ':attribute 不能超过 :max 个字符。',
    ],
    'mimes' => ':attribute 必须是以下格式：:values。',
    'min' => [
        'numeric' => ':attribute 不能小于 :min。',
        'string' => ':attribute 至少 :min 个字符。',
    ],
    'numeric' => ':attribute 必须是数字。',
    'regex' => ':attribute 格式不正确。',
    'required' => '请填写:attribute。',
    'required_if_accepted' => '请填写:attribute。',
    'string' => ':attribute 必须是文本。',
    'unique' => ':attribute 已被使用。',
    'uploaded' => ':attribute 上传失败。',

    'attributes' => [
        'email' => '邮箱',
        'password' => '密码',
        'code' => '订单号',
    ],
];
