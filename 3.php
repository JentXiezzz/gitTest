<?php
//严格类型
//开启严格类型模式，使函数参数 & 返回值需要严格匹配声明类型，不会自动转换。
// declare(strict_types=1);
// function add(int $a , int $b)
// {
//     return $a + $b;
// }

// echo add(1,2);
// echo add("1",2);

//标量类型声明
//函数参数与返回值支持标量声明（int、string、bool、float）。
// declare(strict_types=1);
// function joinTwo(int $a , string $b):string
// {
//     return $a . $b;
// }

// echo joinTwo(1,2)."\n";
// echo joinTwo(1,"2")."\n";

//联合类型
//允许参数或返回值是多种类型。使用管道符 “|” 将多个类型分隔开。
// declare(strict_types=1);
// function joinTwo(int $a , int|string $b):string
// {
//     return $a . $b;
// }

// echo joinTwo(1,2)."\n";
// echo joinTwo(1,"2")."\n";

//交叉类型
//表示一个对象必须同时实现多个接口。
// class Base {}
// interface Logger {}

// function test(Base&Logger $obj) {
//     echo "ok\n";
// }
// class Child extends Base implements Logger{}
// $obj = new Child();
// test($obj);

//枚举

// enum Status:int{
//     case Create = 0;
//     case Apply = 1;
//     case Submit = 2;
//     case Pendding = 3;
//     case Paid = 4;
//     case Repaid = 5;

// }
// function pay(Status $status){
//     echo "ok\n";
// }
// pay(Status::Apply);
// pay(1);

// readonly 属性
// class X{
//     public function __construct(
//         public readonly int $a,
//         public int $b,
//         public readonly string $c="Alice"
//     )
//     {

//     }
// }

// $x = new X(b:3,a:1);
// echo $x->a."\n";
// echo $x->b."\n";
// echo $x->c."\n";
// $x->a = 2;

//只读类
// readonly class X{
//     public function __construct(
//         public int $a,
//         public int $b,
//         public string $c="Alice",
//         public string $d="Alice1",
//         public string $e="Alice2",
//         public string $f="Alice3",
//     )
//     {

//     }
// }
// $x = new X(b:3,a:1,d:"Jhon");
// echo $x->a."\n";
// echo $x->b."\n";
// echo $x->c."\n";
// echo $x->d."\n";
// echo $x->e."\n";
// echo $x->f."\n";

//Match 表达式
// $a = 1;
// $a = "1";
// $a = "2";
// $res = match($a){
//     0 => "Create",
//     1,"1" => "Apply",
//     2 => "Submit",
//     3 => "Pendding",
//     4 => "Paid",
//     5 => "Repaid"
// };

// echo $res."\n";