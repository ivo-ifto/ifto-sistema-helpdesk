FROM ubuntu:22.04

RUN apt-get update --fix-missing
RUN apt-get install -y nano curl apache2 \
  && rm -rf /var/lib/apt/lists/*

# Arguments defined in docker-compose.yml
ARG user
ARG uid

RUN useradd -ms /bin/bash $user

RUN curl -sL https://deb.nodesource.com/setup_22.x | bash -
RUN apt-get install -y nodejs
RUN npm install -g npm@latest

# Create system user to run Composer and Artisan Commands
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user


RUN mkdir -p /home/$user/vue

COPY . /home/$user/vue

WORKDIR /home/$user/vue

RUN npm install
#RUN DISABLE_ESLINT_PLUGIN=true npm run build
RUN npm run build
RUN cp -R /home/$user/vue/dist/* /var/www/html

# Production Settings
# Set working directory
WORKDIR /var/www/html


### Testar com dev  [ COMENTAR DE 67 A 74]
 
WORKDIR /home/$user/vue

EXPOSE 80

ENTRYPOINT ["tail", "-f", "/dev/null"]


### Rodar no Dev Com testes Endpoint to Endpoint (E2E)

#RUN a2enmod rewrite
#RUN service apache2 restart
#ENTRYPOINT /usr/sbin/apachectl -D FOREGROUND



# Comentar no arquivo em Vue/.env

#NODE_ENV=development
#DDD=development
#VUE_APP_NODE_ENV=development
#DISABLE_ESLINT_PLUGIN=true

# Renomear docker/nginx/laravel.conf.prod para laravel.conf
# Renomear docker/nginx/laravel.conf para laravel.conf.dev
