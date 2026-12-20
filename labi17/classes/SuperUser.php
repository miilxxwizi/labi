<?php
class SuperUser extends User implements ISuperUser, IAuthorizeUser
{
    public $role;
    public static $count = 0;

    public function __construct($name, $login, $password, $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    public function showInfo()
    {
        echo "<p>Имя: {$this->name}<br>Логин: {$this->login}<br>Пароль: {$this->password}<br>Роль: {$this->role}</p>";
    }

    public function getInfo()
    {
        $info = [];
        foreach ($this as $key => $value) {
            $info[$key] = $value;
        }
        return $info;
    }

    public function auth($login, $password)
    {
        return $this->login == $login && $this->password == $password;
    }
}
