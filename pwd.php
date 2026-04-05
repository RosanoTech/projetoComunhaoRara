<?php
$hash = password_hash("12345678", PASSWORD_DEFAULT);

echo $hash .'<br>';

if(password_verify('12345678',$hash)) {
    echo 'Sua senha é valida!';

}else{
    echo 'Sua senha é inválida';
}

?>