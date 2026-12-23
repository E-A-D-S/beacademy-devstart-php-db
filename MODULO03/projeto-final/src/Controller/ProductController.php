<?php

declare(strict_types=1);

namespace App\Controller;

use App\Connection\Connection;
use Dompdf\Dompdf;

class ProductController extends AbstractController
 {
   public function listAction(): void
   {
      $con = Connection::getConnection();

      $result = $con->prepare('SELECT * FROM tb_product');
      $result->execute();
      
      parent::render ('product/list', $result);
   }

   public function addAction(): void
   {
      $con = Connection::getConnection();

      if ($_POST) {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $value = $_POST['value'];
            $photo = $_POST['photo'];
            $quantity = $_POST['quantity'];
            $categoryId = $_POST['category'];
            $createdAt = date('Y-m-d H:i:s');

            $query = "
            INSERT INTO tb_product
            (name, description, value, photo, quantity, category_id, created_at) 
            VALUES 
            (?, ?, ?, ?, ?, ?, ?);
            ";

            $result = $con->prepare($query);
            $result->execute([$name, $description, $value, $photo, $quantity, $categoryId, $createdAt]);

            echo 'pronto, produto adiionado';
      }

      $result = $con->prepare('SELECT * FROM tb_category');
      $result->execute();

      parent::render ('product/add', $result);

   }

   public function editAction(): void
   {

      $id = $_GET['id'];

      $con = Connection::getConnection();
      //$categories = $con->prepare('SELECT * FROM tb_category');
      //$categories->execute();

      
      if ($_POST) {
         $name = $_POST['name'];
         $description = $_POST['description'];
         $value = $_POST['value'];
         $photo = $_POST['photo'];
         $quantity = $_POST['quantity'];

         $query = "
            UPDATE tb_product SET
            name=?,
            description=?,
            value=?,
            photo=?,
            quantity=?
         WHERE id=?
      ";

         $resultUpdate = $con->prepare($query);
         $resultUpdate->execute([$name, $description, $value, $photo, $quantity, $id]);

         echo 'pronto, produto atualizado';
      }   
      $product = $con->prepare('SELECT * FROM tb_product WHERE id=?');
      $product->execute([$id]);

      parent::render('product/edit', [
         'product' => $product->fetch(\PDO::FETCH_ASSOC),
      ]);
   }

   public function removeAction(): void
   {
      $id = $_GET['id'];

      $con = Connection::getConnection();

      $result = $con->prepare('DELETE FROM tb_product WHERE id=?');
      $result->execute([$id]);

      parent::renderMessage('pronto, produto excluido');
   }
      public function reportAction(): void
      {

         $con = Connection::getConnection();

         $result = $con->prepare('SELECT prod.id, prod.name, prod.quantity, cat.name as category FROM tb_product prod INNER JOIN tb_category cat ON prod.category_id = cat.id');
         $result->execute();

         $content ='';

         while($product = $result->fetch(\PDO::FETCH_ASSOC)) {
             // Escapa o texto do banco antes de montar o HTML do PDF.
            $product = array_map(fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES), $product);
            extract($product);

            $content .= "
               <tr>
                  <td>{$id}</td>
                  <td>{$name}</td>
                  <td>{$quantity}</td>
                  <td>{$category}</td>
                  </tr>
               ";
         }

         $html = "
         <h1>Relatorio de produtos no estoque</h1>

         <table border='1' width='100%'>
               <thead>
                  <tr>
                     <th>#ID</th>
                     <th>Nome</th>
                     <th>Quantidade</th>
                     <th>Categoria</th>
                     </tr>
               </thead>
               <body>
               {$content}
               </tbody>
            </table>
         ";

         $pdf = new Dompdf();
         $pdf->loadHtml($html);

         $pdf->render();

         $pdf->stream();

      }
}

