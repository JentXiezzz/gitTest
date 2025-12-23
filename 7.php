<?php
// 定义主题接口，提供注册和删除观察者的方法
interface Subject {
    public function attach(Observer $observer);//注册观察者
    public function detach(Observer $observer);//删除观察者
    public function notify();//通知观察者
}

// 具体主题类
class UserRegister implements Subject {
    private $observers = [];
    //注册观察者
    public function attach(Observer $observer) {
        $this->observers[spl_object_id($observer)] = $observer;
    }
    //删除观察者
    public function detach(Observer $observer) {
        unset($this->observers[spl_object_id($observer)]);
    }
    //通知观察者（遍历所有观察者，并依次通知）
    public function notify() {
        foreach ($this->observers as $observer) {
            $observer->update();
        }
    }
}

// 定义观察者接口，实现通知后的处理逻辑（update）
interface Observer {
    public function update();
}

// 具体观察者类 邮件通知
class EmailNotifier implements Observer {
    public function update() {
        echo "邮件通知：注册成功\n";
    }
}

// 具体观察者类 B
class SMSNotifier  implements Observer {
    public function update() {
        echo "短信通知：注册成功\n";
    }
}

// 客户端代码
$subject = new UserRegister(); // 创建主题对象

// 注册观察者
$emailNotifier = new EmailNotifier();
$smsNotifier = new SMSNotifier();

$subject->attach($emailNotifier);
$subject->attach($smsNotifier);

// 用户注册后，触发通知
$subject->notify(); // 主题状态发生变化，通知所有观察者

// 输出：
// 主题状态发生变化
// 具体观察者A收到通知，并进行处理
// 具体观察者B收到通知，并进行处理