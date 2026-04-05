<?php
include_once '../config/conexao.php';

   
    $username = $_POST['username'];
    $password = $_POST['password'];


    if(empty($username) || empty($password)){
        //echo "3 não passei os valores!";
        echo '3';
    }else{

        $query_usuario = "SELECT id, cpf, username, password FROM login WHERE username='$username' LIMIT 1";
        
        $cad_user = $pdo->prepare($query_usuario);
        $cad_user->execute();
        $rowCount = $cad_user->rowCount();


        if(($cad_user) AND ($rowCount !=0)){
        
            $row_usuario = $cad_user->fetch(PDO::FETCH_ASSOC);
            $senhaBanco = $row_usuario['password'];   
                           
            if(password_verify($password, $senhaBanco)){
                //37072303847
                $cpf = $row_usuario['cpf'];
                $sql = "SELECT nome FROM membros WHERE cpf= $cpf ";
                $getNome = $pdo->prepare($sql);
                $getNome->execute();
                $rowCount2 = $getNome->rowCount();
                if ($rowCount2 > 0){
                    $row_usuario2 = $getNome->fetch(PDO::FETCH_ASSOC);
                    $nome = $row_usuario2['nome'];
                }        
                

                session_start();
                $_SESSION['id'] = $row_usuario['id'];
                $_SESSION['cpf'] = $cpf;
                $_SESSION['username'] = $row_usuario['username'];
                $_SESSION['nome'] = $row_usuario2 ['nome'];
                echo "1";
                
            }else{
                echo  "2";
            }    
             
        }else{
              echo  "2";            
        }      
    }

    