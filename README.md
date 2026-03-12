## 💻 Itone Easy - Backend

Olá desenvolvedor(a)!

Seja bem-vindo ao código fonte do backend do Itone Easy.

Construído utilizando o Laravel Framework v10.10.

----

## 👣 Passos para configurar o ambiente com Docker

Certifique-se que você tem instalado o GIT, Docker e Docker Compose no seu computador.

- **GIT**: `https://git-scm.com/downloads`
- **Docker CE**: `https://docs.docker.com/install/`
- **Docker Compose**: `https://docs.docker.com/compose/install/`

Depois de instalar essas ferramentas, siga os passos seguintes.

#### 1) Clonar o repositório

```shell
git clone <REPO_URL>
cd backend
```

#### 2) Subir os containers

```shell
docker compose up -d
```

#### 3) Criar os bancos de dados dentro do container do MariaDB

```shell
docker compose exec -T mariadb10-database mysql -h0.0.0.0 -uroot -proot < database/reset_databases.sql
```

#### 4) Instalar as dependências PHP com Composer dentro do container

```shell
docker compose exec itone-backend composer install
```

#### 5) Criar o arquivo `.env`

```shell
cp .env.example .env
```

Edite o arquivo `.env` e ajuste as variáveis de banco de dados para apontar para o container MariaDB:

- **DB_HOST**: `mariadb10-database`
- **DB_PORT**: `3306`

#### 6) Gerar a chave da aplicação

```shell
docker compose exec itone-backend php artisan key:generate --ansi
```

#### 7) Executar as migrations (e seeders, se houver)

```shell
docker compose exec itone-backend php artisan migrate --seed
```

#### 8) Gerar a documentação da API com o Scribe

```shell
docker compose exec -u1000:1000 itone-backend php artisan scribe:generate
```

Após gerar, acesse `http://localhost:8080/docs` para visualizar a documentação.

Agora basta acessar `http://localhost:8080` no seu browser.

----

## 🔌 Serviços disponíveis no Docker

- **mariadb10-database**: banco principal MariaDB na porta `3306`
- **redis-database**: Redis na porta `6379`
- **itone-backend**: aplicação Laravel servida via Apache na porta `8080`
- **mailpit**: ferramenta para captura de e-mails nas portas `8025` (web) e `1025` (SMTP)
- **ssh-server**: servidor SSH exposto na porta `2222`

