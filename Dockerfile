# ============================================================
# Imagem do servidor web: PHP 8.2 + Apache
# ============================================================
FROM php:8.2-apache

# Instala a extensão mysqli, usada pelo PHP para conversar com o MySQL
RUN docker-php-ext-install mysqli

# Configurações do PHP:
# - fuso horário de Brasília (para as datas ficarem corretas)
# - limites de upload: cada foto até 5 MB e até 10 arquivos por envio
#   (o próprio sistema limita a 5 fotos por denúncia e mostra o erro)
RUN { \
      echo 'date.timezone = America/Sao_Paulo'; \
      echo 'upload_max_filesize = 5M'; \
      echo 'post_max_size = 55M'; \
      echo 'max_file_uploads = 10'; \
    } > /usr/local/etc/php/conf.d/cidade-ativa.ini

# Substitui a configuração padrão do Apache pela do projeto
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Copia o código do projeto para dentro da imagem
# (no docker-compose essas pastas também são montadas como volume,
#  assim as alterações nos arquivos aparecem sem precisar reconstruir)
COPY frontend/ /var/www/html/frontend/
COPY backend/  /var/www/html/backend/

# Permite que o Apache (usuário www-data) grave as imagens enviadas
RUN chown -R www-data:www-data /var/www/html/backend/uploads
