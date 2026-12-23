<h1>  Editar Produto</h1>
<?php

    extract($data);

 ?>
<form action="" method="post">
    <label for="name">Nome</label>
    <input value="<?php echo htmlspecialchars((string) $product['name'], ENT_QUOTES); ?>" id="name" name="name" type="text" class="form-control mb-3">

    <label for="description">Descrição</label>
    <textarea id="description" name="description" class="form-control mb-3"><?php echo htmlspecialchars((string) $product['description'], ENT_QUOTES); ?></textarea>

    <label for="value">Preço</label>
    <input id="value" name="value" value="<?php echo htmlspecialchars((string) $product['value'], ENT_QUOTES); ?>" type="text" class="form-control mb-3">

    <label for="quantity">Quantidade</label>
    <input id="quantity" value="<?php echo htmlspecialchars((string) $product['quantity'], ENT_QUOTES); ?>" name="quantity" class="form-control mb-3"></textarea>

    <label for="photo">Foto</label>
    <input id="photo" name="photo" value="<?php echo htmlspecialchars((string) $product['photo'], ENT_QUOTES); ?>" type="text" class="form-control mb-3">

    <button class="btn btn-primary">Atualizar</button>
</form>

