<?php

class Profile {
    public string $city = 'Beijing';
}

class User {
    public int $id = 1;       // 基本类型属性
    public Profile $profile;  // 对象属性
}

$u1 = new User();
$u1->profile = new Profile();

$u2 = clone $u1;
$u2->id = 2;
$u2->profile->city = 'Shanghai';

echo $u1->id;            // 1 原对象不会被影响
echo $u1->profile->city; // Shanghai 原对象会被影响
