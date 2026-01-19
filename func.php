<?php



function getUsersList()  
{
    $file = file_get_contents('db/users_hash.json');
    if (!$file) {
        echo "Не найден файл для чтения";
    }
    $users = json_decode($file, true);
    return $users;
}



function existsUser($login) 
{
    $users = getUsersList();

    for ($i = 0; $i < count($users); $i++) {
        if ($users[$i]['login'] == $login) {
            return true;
        }
    }

    return false;
}

function checkPassword($login, $password) 
{
    $users = getUsersList();

    if (existsUser($login)) {
        for ($i = 0; $i < count($users); $i++) {
            if ($users[$i]['login'] === $login) {
                if (password_verify($password, $users[$i]['password'])) {
                    return true;
                }
            }
        }

        return false;
    }

    return false;
}

function getCurrentUser($login) 
{
    $users = getUsersList();
    for ($i = 0; $i < count($users); $i++) {
        if ($users[$i]['login'] === $login) {
            return $users[$i]['login'];
        }
    }
    return null;
}


function setUserLoginTime() 
{
    $filename = 'db/time.txt';
    $file = fopen($filename, 'w+');
    fwrite($file, time());
}

function getTimeDiffrents() 
{
    $filename = 'db/time.txt';
    $enter_time = file_get_contents($filename);
    return time() - $enter_time;
}



function getTimeSale()
{

    $day = date('d');
    $month = date('m');
    $year = date('Y');
    $timestamp = mktime(20, 59, 59, $month, $day, $year);
    $time = time();
    $action_time = $timestamp - $time;
    return $action_time;
}


function setUserBirthday($birthday) 
{
    $filename = 'db/birthday.txt';
    $file = fopen($filename, 'w+');
    fwrite($file, $birthday);
}


function getToday() { 
    $today = date("Y-m-d");
    return $today;
}

function setUserData($login, $birthday) {
    $filename = 'db/birthdays.json';
    $file = file_get_contents($filename);
    $birthdays = json_decode($file, true);
    $birthdays[$login] = $birthday;

    $fileopen = fopen($filename, 'w+');
    fwrite($fileopen, json_encode($birthdays));
}

function getUserData($login) {
    $filename = 'db/birthdays.json';
    $file = file_get_contents($filename);
    $birthdays = json_decode($file, true);

    if(isset($birthdays[$login])) {
        return $birthdays[$login];
    }
    else {
        return false;
    }
}


?>