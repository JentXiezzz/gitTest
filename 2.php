<?php
readonly class User {
    public string $name;
    public int $age;

    public function __construct(string $name,int $age) {
        $this->name = $name;
        $this->age = $age;
    }
}

$u = new User("Tom",25);
$u->name = "Jack";   //  FatalError：readonly 属性不可修改
$u->age = 30;   //  FatalError：readonly 属性不可修改
