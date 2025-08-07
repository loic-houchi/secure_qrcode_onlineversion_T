<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>QR Code Facebook avec partage WhatsApp</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      padding: 30px;
    }

    #qrcode {
      margin: 20px auto;
    }

    button, a.whatsapp-share {
      margin: 10px;
      padding: 10px 20px;
      text-decoration: none;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .generate-btn {
      background-color: #1877f2;
      color: white;
    }

    .generate-btn:hover {
      background-color: #145dbf;
    }

    .whatsapp-share {
      background-color: #25D366;
      color: white;
      display: inline-block;
    }

    .whatsapp-share:hover {
      background-color: #1DA851;
    }
  </style>
</head>
<body>

<h2>QR Code vers Facebook</h2>

<div id="qrcode"></div>

<!-- Bouton Générer QR Code --> 
<button class="generate-btn" onclick="generateQRCode()">Générer le QR Code</button>

<!-- Lien de partage WhatsApp -->
<a id="whatsappLink" class="whatsapp-share" href="#" target="_blank">
  Partager via WhatsApp
</a>

<!-- QRCode.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
function generateQRCode() {
  const facebookURL = "https://www.facebook.com";

  // Générer QR Code
  document.getElementById("qrcode").innerHTML = "";
  new QRCode(document.getElementById("qrcode"), {
    text: facebookURL,
    width: 200,
    height: 200
  });

  // Mettre à jour le lien WhatsApp
  const message = encodeURIComponent("Hey ! Clique ici pour accéder à Facebook : " + facebookURL);
  document.getElementById("whatsappLink").href = "https://wa.me/?text=" + message;
}
</script>

</body>
</html>
