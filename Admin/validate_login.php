<?php

    $mobileno=$_POST['mobileno'];
    $password=$_POST['password'];
    if($mobileno==9786013196 && $password==88221)
    {
        session_start();

        $_SESSION['username'] = '9786013196';

        $status['status']=true;
        $status['msg']='successfull';
    }
    else
    {
        $status['status']=false;
        $status['msg']='Invalid Creditanls';
    }

    echo json_encode($status);
?>