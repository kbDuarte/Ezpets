<?php
session_start();
include_once('../sistema/config/connection.php');
include_once('../dashboard-pages/profile-config.php'); 

//if(isset($_FILES['img-pf']) && !empty($_POST)){
    try {
        $dir = "img/profile/";
        // diretorio para as imagens
        date_default_timezone_set('America/Sao_Paulo');
        $img = $_FILES['img-pf']; 
        $ext = strtolower(substr($img['name'],-4)); //Pegando extens«ªo do arquivo 
        $new_name = date("Y.m.d-H.i.s") . $ext; //Definindo um novo nome para o arquivo 
        move_uploaded_file($img['tmp_name'], $dir.$new_name); //Fazer upload do arquivo 
        $caminhoIMG = $dir.$new_name;
        
      
     
        $sql = "UPDATE tb_petshop SET img_ps = :img_ps WHERE id_petshop = :idps";

      $stmt = $conn->prepare($sql);
      $stmt->bindParam(':img_ps', $caminhoIMG);
      $stmt->bindParam(':idps', $idps);
 
      $stmt->execute();
        
                        
        }
        catch (PDOException $e) {
                echo "Erro ao cadastrar produto: " . $e->getMessage();
        }
            //   $conn = null;
    
    
    echo"
        <script>
            console.log('Imagem atualizada com sucesso!')
            location.href = '../dashboard-pages/profile-config.php'
        </script>";
 //  }


?>
 