<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arquivos</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonte tecnológica -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&display=swap" rel="stylesheet">

     <link rel="icon" href="<?php echo APP . '/imagem/AgendPlen.png'; ?>" type="image/x-icon">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #020617);
            color: #e2e8f0;
            font-family: 'Orbitron', sans-serif;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #38bdf8;
            text-shadow: 0 0 10px #38bdf8;
        }

        .btn-primary {
            background: linear-gradient(45deg, #06b6d4, #3b82f6);
            border: none;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 10px #3b82f6;
        }

        .btn-danger {
            background: linear-gradient(45deg, #ef4444, #b91c1c);
            border: none;
        }

        .btn-danger:hover {
            transform: scale(1.05);
            box-shadow: 0 0 10px #ef4444;
        }

        table {
            background-color: #020617;
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(90deg, #1e293b, #0f172a);
        }

        th, td {
            text-align: center;
            vertical-align: middle;
        }

        tr {
            transition: 0.3s;
        }

        tbody tr:hover {
            background-color: #1e293b;
            transform: scale(1.01);
        }

        .container-box {
            background: rgba(15, 23, 42, 0.8);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.2);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="container-box">
        <h1>
            <img src="<?php echo APP . '/imagem/AgendPlen.png'; ?>" style="width:90px">
            Arquivos
        </h1>

        <p>
            <a class="btn btn-info mb-3" href="<?php echo APP; ?>/usuario/arquivar">👤 Usuarios</a>
            <a class="btn btn-success mb-3" href="<?php echo APP; ?>/categoria/categorizando">📂 Categorias</a>
        </p>
        
 <a class="btn btn-primary mb-3" href="novo">+ Novo arquivo</a>
 
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Arquivo</th>
                    <th>Excluir</th>
                    <th>Editar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($dados as $arquivo) {
                        echo "
                        <tr>
                            <td>{$arquivo['id']}</td>
                            <td>{$arquivo['nome']}</td>
                            <td>{$arquivo['tipo']}</td>
                            <td>{$arquivo['arquivo']}</td>
                            <td><a class='btn btn-danger btn-sm' href='excluir/{$arquivo['id']}'>✖</a></td>
                            <td><a class='btn btn-primary btn-sm' href='editar/{$arquivo['id']}'>✎</a></td>
                        </tr>
                        ";
                    }   
                ?>
            </tbody>
        </table>

    
</div>

</body>
</html>