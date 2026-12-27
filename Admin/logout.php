<?php

    session_start();      
    session_unset();       
    session_destroy();  

    $status['status']=true;
    $status['msg']='successfull';

    echo json_encode($status);
?>