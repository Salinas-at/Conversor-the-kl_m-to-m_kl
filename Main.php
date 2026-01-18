<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="A new web page">
    <meta name="robots" content="index, follow">
    <link rel="icon" href="favicon.ico">
    <title>Document</title>
    <style>
        body {
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    min-height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Contenedor general */
.contenedor {
    background-color: #ffffff;
    padding: 25px;
    width: 320px;
    border-radius: 10px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    text-align: center;
}

/* Título */
.contenedor h2 {
    margin-bottom: 20px;
    color: #333;
}

/* Inputs y select */
.contenedor input,
.contenedor select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    outline: none;
}

/* Enfoque */
.contenedor input:focus,
.contenedor select:focus {
    border-color: #4facfe;
}

/* Botón */
.contenedor button {
    width: 100%;
    padding: 10px;
    background-color: #4facfe;
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.1s ease;
}

/* Hover botón */
.contenedor button:hover {
    background-color: #00c6ff;
    transform: scale(1.02);
}

/* Resultado */
.resultado {
    margin-top: 15px;
    font-size: 18px;
    font-weight: bold;
    color: #2c3e50;
}
    </style>
</head>
<body>
      <div class="contenedor">
        <h2>Conversor de unidades</h2>
        
        <form method="post">
          <input type="number" name="valor" step="any" required>
          
          <select name="conversion">
            <option value="m_km">Metros a Kilometros</option>
            <option value="km_m">Kilomentros a metros</option>
          </select>
          
          <button type="submit">Convertir
          </button>
        </form>
        
        <?php
        if (isset($resultado)) {
        echo "<p class='resultado'>Resultado: $resultado</p>";
    }
    ?>
    </div>
        
        <?php 
        if($_SERVER ["REQUEST_METHOD"] == "POST") {
        $valor = $_POST['valor'];
        $conversion = $_POST['conversion'];
        
          switch ($conversion) {
            case 'm_km':
           echo "resultado: " . ($valor / 1000);
            break;
            
            case 'km_m':
            echo "resultado: " . ($valor * 1000);
            break;
          }
        }
        ?>
</body>
</html>