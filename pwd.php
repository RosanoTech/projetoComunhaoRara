<?php
$hash = password_hash("R@ra_ADM8anos", PASSWORD_DEFAULT);

echo $hash .'<br>';

if(password_verify('R@ra_ADM8anos',$hash)) {
    echo 'Sua senha é valida!';

}else{
    echo 'Sua senha é inválida';
}

?>