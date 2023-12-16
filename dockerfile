FROM ubuntu:20.04

# Fix debconf warnings upon build
ARG DEBIAN_FRONTEND=noninteractive

# Install Nginx.
RUN apt-get update
RUN apt-get install -y locales zsh tzdata vim git curl netcat mysql-client nginx php7.4-fpm nodejs npm
RUN rm -rf /var/lib/apt/lists/*
RUN localedef -i ko_KR -c -f UTF-8 -A /usr/share/locale/locale.alias ko_KR.UTF-8
RUN ln -sf /usr/share/zoneinfo/Asia/Seoul /etc/localtime
RUN apt-get clean
ENV LANG ko_KR.utf8

RUN sh -c "$(curl -fsSL https://raw.githubusercontent.com/robbyrussell/oh-my-zsh/master/tools/install.sh)"

RUN git clone https://github.com/zsh-users/zsh-autosuggestions ~/.zsh/zsh-autosuggestions

RUN echo "source ~/.zsh/zsh-autosuggestions/zsh-autosuggestions.zsh" >> ~/.zshrc


RUN echo "\ndaemon off;" >> /etc/nginx/nginx.conf
RUN chown -R www-data:www-data /var/lib/nginx

COPY ./pub/conf/default /etc/nginx/sites-available/default
COPY ./pub/conf/99-overrides.ini  /etc/php/7.4/fpm/conf.d/99-overrides.ini
COPY ./pub/conf/99-overrides.ini  /etc/php/7.4/cli/conf.d/99-overrides.ini

# Define working directory.
WORKDIR /var/www/html

# Define default command.
CMD service php7.4-fpm start && service nginx start && tail -f /dev/null

# Expose ports.
EXPOSE 80
