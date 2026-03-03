<h1>Novo Produto</h1>

<form action="/produtos" method="POST">
@csrf
<input type="text" name="nome" placeholder="Nome do Produto">
<button type="submit">Salvar</button>
</form>
