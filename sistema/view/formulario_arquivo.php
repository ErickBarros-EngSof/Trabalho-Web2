<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Arquivo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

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

<body class="container p-2">

    <div class="container-box">

        <h1>
            <img src="<?php echo APP . '/imagem/AgendPlen.png'; ?>" style="width:90px">    
            Cadastro de Arquivo
        </h1>

        <form action="<?php echo APP.'/arquivo/salvar'; ?>" method="POST">

            <div class="mb-3">
                <label class="form-label">ID</label>
                <input readonly type="text" class="form-control" name="id" value="<?php echo $dados['id'] ?? ''; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" class="form-control" name="nome" value="<?php echo $dados['nome'] ?? ''; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo</label>
                <select class="form-select" name="tipo">
                    <option <?php echo $dados['arquivo'] == 'PDF'? 'selected': ''; ?> value="PDF">PDF</option>
                    <option <?php echo $dados['arquivo'] == 'PNG'? 'selected': ''; ?> value="PNG">PNG</option>
                    <option <?php echo $dados['arquivo'] == 'JPG'? 'selected': ''; ?> value="JPG">JPG</option>
                    <option <?php echo $dados['arquivo'] == 'JPEG'? 'selected': ''; ?> value="JPEG">JPEG</option>
                    <option <?php echo $dados['arquivo'] == 'GIF'? 'selected': ''; ?> value="GIF">GIF</option>
                    <option <?php echo $dados['arquivo'] == 'DOC'? 'selected': ''; ?> value="DOC">DOC</option>
                    <option <?php echo $dados['arquivo'] == 'DOCX'? 'selected': ''; ?> value="DOCX">DOCX</option>
                    <option <?php echo $dados['arquivo'] == 'XLS'? 'selected': ''; ?> value="XLS">XLS</option>
                    <option <?php echo $dados['arquivo'] == 'XLSX'? 'selected': ''; ?> value="XLSX">XLSX</option>
                    <option <?php echo $dados['arquivo'] == 'TXT'? 'selected': ''; ?> value="TXT">TXT</option>
                    <option <?php echo $dados['arquivo'] == 'ZIP'? 'selected': ''; ?> value="ZIP">ZIP</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Caminho do Arquivo</label>
                <input type="text" class="form-control" name="arquivo" value="<?php echo $dados['arquivo'] ?? ''; ?>">
            </div>

            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="<?php echo APP.'/arquivo/listar'; ?>" class="btn btn-secondary">Voltar</a>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>