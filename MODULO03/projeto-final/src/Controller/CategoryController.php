<?php

declare(strict_types=1);

namespace App\Controller;

use App\Connection\Connection;


class CategoryController extends AbstractController
 {
    
  public function listAction(): void
  {
    $con = Connection::getConnection();

    $result = $con->prepare('SELECT * FROM tb_category');
    $result->execute();


    parent::render('category/list', $result);

  }
    public function addAction(): void
    {
        if($_POST) {
            $name = $_POST['name'];
            $description = $_POST['description'];

            $query = "INSERT INTO tb_category(name, description) VALUEs (?, ?)";
            
            $con = Connection::getConnection();

            $result = $con->prepare($query);
            $result->execute([$name, $description]);

            echo 'pronto, categoria inserida';
        }
            parent::render ('category/add');
        }

        public function removeAction(): void
        {
          $con = Connection::getConnection();
            $id = $_GET['id'];

            $query = "DELETE FROM tb_category WHERE id=?";
            $result =$con->prepare($query);
            $result->execute([$id]);

            echo 'pronto, categoria excluida';
        }

            public function updateAction(): void
            {
                $id = $_GET['id'];
                
                $con = Connection::getConnection();
                
                if ($_POST) {
                    $newName = $_POST['name'];
                    $newDescription = $_POST['description'];

                    $queryUpdate = "UPDATE tb_category SET name=?, description=? WHERE id=?";

                    $result = $con->prepare($queryUpdate);
                    $result->execute([$newName, $newDescription, $id]);

                    echo 'Pronto, Categoria Atualizada';
                }


                $query = "SELECT * FROM tb_category WHERE id=?";

                $result = $con->prepare($query);
                $result->execute([$id]);

                $data = $result->fetch(\PDO::FETCH_ASSOC);

                parent::render('category/edit' , $data);
            }
}
