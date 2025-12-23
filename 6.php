<?php
#[Attribute(Attribute::TARGET_PROPERTY)]
class Inject {}

class UserService {
    public function sayHi() { echo "Hi!"; }
}

class UserController {
    #[Inject]
    public UserService $service;
}

// 简单 DI 容器
$controller = new UserController();
$refClass = new ReflectionClass($controller);

foreach ($refClass->getProperties() as $prop) {
    // 筛选有 Inject Attribute 的属性
    foreach ($prop->getAttributes(Inject::class) as $attr) {
        
        $prop->setValue($controller, new ($prop->getType()->getName())());
    }
}

// 使用依赖注入
$controller->service->sayHi(); // 输出 Hi!