<?php
$podName  = getenv('POD_NAME') ?: 'desconocido';
$nodeName = getenv('NODE_NAME') ?: 'desconocido';
$banner   = getenv('BANNER')   ?: 'Sin banner';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>App K8s PHP - Analizador de Texto</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }
    textarea {
      width: 100%;
      min-height: 100px;
    }
    .card {
      border: 1px solid #ccc;
      padding: 15px;
      margin-top: 15px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <h1><?php echo htmlspecialchars($banner); ?></h1>

  <p>Hola desde el Pod: <strong><?php echo htmlspecialchars($podName); ?></strong></p>
  <p>Corriendo en el Nodo: <strong><?php echo htmlspecialchars($nodeName); ?></strong></p>

  <hr>

  <h2>Analizador de texto (Frontend → Backend)</h2>
  <p>Escribe una frase y el backend te regresará información sobre ese texto.</p>

  <form id="text-form">
    <label for="mensaje">Frase o texto:</label><br><br>
    <textarea id="mensaje" required placeholder="Escribe aquí tu mensaje..."></textarea>
    <br><br>
    <button type="submit">Analizar texto</button>
  </form>

  <div class="card">
    <h3>Resultado:</h3>
    <div id="resultado">Aún no hay resultado.</div>
  </div>

  <script>
    const form = document.getElementById('text-form');
    const resultadoDiv = document.getElementById('resultado');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const mensaje = document.getElementById('mensaje').value;

      try {
        const resp = await fetch('backend.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({ mensaje })
        });

        const data = await resp.json();

        if (resp.ok) {
          resultadoDiv.innerHTML = `
            <p><strong>Texto original:</strong> ${data.original}</p>
            <p><strong>En mayúsculas:</strong> ${data.mayusculas}</p>
            <p><strong>En minúsculas:</strong> ${data.minusculas}</p>
            <p><strong>Número de caracteres:</strong> ${data.longitud}</p>
            <p><strong>Número de palabras:</strong> ${data.palabras}</p>
          `;
        } else {
          resultadoDiv.innerHTML = `<p style="color:red;">Error: ${data.error || 'Error desconocido'}</p>`;
        }
      } catch (err) {
        resultadoDiv.innerHTML = `<p style="color:red;">Error de conexión con el backend</p>`;
      }
    });
  </script>
</body>
</html>
