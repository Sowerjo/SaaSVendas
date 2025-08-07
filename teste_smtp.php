<?php
require_once '_core/_includes/config.php';
require_once '_core/_includes/functions/data.php';

if (html_mail('seu-email@domínio.com','Teste SMTP','<p>funciona!</p>')) {
  echo 'Enviado com sucesso';
} else {
  echo 'Falhou: ' . htmlspecialchars($mail->ErrorInfo);
}
