
<h1> Editar Categoria</h1>

<form action="" method="post">
    <label for="name">Nome</label>
    <input value="<?php echo htmlspecialchars((string) $data['name'], ENT_QUOTES); ?>" id="name" name="name" type="text" class="form-control mb-3">

    <label for="description">Descrição</label>
    <textarea id="description" name="description" class="form-control"><?php echo htmlspecialchars((string) $data['description'], ENT_QUOTES);?></textarea>

    <button class="btn btn-primary">Atualizar</button>
</form>

