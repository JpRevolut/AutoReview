# AutoReview

## Sobre o projeto

O AutoReview é uma aplicação WEB para gerenciamento e consulta de avaliações de automóveis, desenvolvida para a disciplina de Instalação e Configuração de Servidores (ICS) do IFRN.

O projeto foi desenvolvido em duas etapas:

- **Primeira etapa:** implantação em ambiente virtualizado local utilizando o VirtualBox.
- **Segunda etapa:** migração da aplicação para a nuvem utilizando Microsoft Azure e MariaDB Cloud.

## Funcionalidades

- CRUD completo de marcas.
- CRUD completo de automóveis.
- Avaliações de 0 a 10.
- Consulta pública das avaliações.
- Autenticação do painel administrativo.
- Acesso à aplicação pela Internet.

## Tecnologias utilizadas

| Tecnologia | Finalidade |
|---|---|
| Debian Linux | Sistema operacional |
| Oracle VirtualBox | Virtualização local |
| Microsoft Azure | Infraestrutura em nuvem |
| Apache2 | Servidor WEB |
| MariaDB | Banco de dados relacional |
| MariaDB Cloud | Banco de dados como serviço |
| PHP e PDO | Desenvolvimento e conexão com o banco |
| SQL | Manipulação dos dados |
| HTML e CSS | Interface WEB |
| Bootstrap | Estilização da aplicação |
| SSH | Administração remota |
| No-IP | DNS público |
| Let's Encrypt | Certificados digitais |
| Certbot | Gerenciamento dos certificados |
| Git e GitHub | Versionamento do projeto |

---

# 1. Primeira Etapa — Implantação Local

## 1.1 Arquitetura

A aplicação utiliza três máquinas virtuais Debian no VirtualBox.

| Máquina virtual | Endereço IP interno | Função |
|---|---|---|
| Cliente | 192.168.100.100 | Navegador WEB |
| WEB | 192.168.100.10 | Apache2 e PHP |
| Database | 192.168.100.20 | MariaDB |

As máquinas virtuais estão conectadas à rede interna `rede_ics`, utilizando a sub-rede `192.168.100.0/24`.

```mermaid
flowchart TD
    A["VM Cliente - 192.168.100.100"]
    B["VM WEB - 192.168.100.10"]
    C["VM Database - 192.168.100.20"]
    D["Frontend - autoreview.com.br"]
    E["Backend - autoreview.backend.biz"]

    A -->|HTTP - Porta 80| B
    B <-->|PDO - Porta 3306| C
    B --- D
    B --- E
```

## 1.2 Configuração de rede

### VM Cliente

| Interface | Modo | IPv4 |
|---|---|---|
| enp0s3 | Rede interna | 192.168.100.100/24 |
| enp0s8 | NAT | Automático via DHCP |

A interface `enp0s3` permite a comunicação com os servidores.

A interface `enp0s8` permite o acesso à Internet para carregar recursos externos, como o Bootstrap.

### Resolução de nomes

Arquivo `/etc/hosts` da VM Cliente:

```text
192.168.100.10 autoreview.com.br
192.168.100.10 autoreview.backend.biz
```

## 1.3 Sites da aplicação

### Frontend

http://autoreview.com.br

Site público destinado à consulta dos automóveis, suas marcas e avaliações.

### Backend

http://autoreview.backend.biz

Painel administrativo destinado ao gerenciamento de marcas e automóveis, protegido pela autenticação Basic do Apache2.

Os dois sites são hospedados no mesmo servidor WEB através de VirtualHosts.

Os endereços desta etapa são utilizados exclusivamente no ambiente de laboratório.

## 1.4 Etapas da implantação

1. Criar três máquinas virtuais Debian no VirtualBox.
2. Configurar a rede interna e os endereços IP.
3. Instalar Apache2, PHP e php-mysql na VM WEB.
4. Instalar MariaDB na VM Database.
5. Importar o arquivo estrutura.sql.
6. Configurar o acesso remoto ao MariaDB.
7. Criar o usuário do banco com permissões CRUD.
8. Configurar os VirtualHosts do Apache2.
9. Copiar os arquivos dos sites para seus respectivos diretórios em /var/www.
10. Configurar a conexão PHP em /var/www/autoreview-config/conexao.php.
11. Configurar a autenticação do backend com .htaccess e .htpasswd.
12. Configurar os domínios no arquivo /etc/hosts da VM Cliente.
13. Acessar os sites pelo navegador da VM Cliente.

## 1.5 Segurança

- Autenticação Basic do Apache2.
- Consultas preparadas utilizando PDO.
- Usuário do banco com permissões limitadas.
- Arquivo de conexão fora dos diretórios públicos.
- Credenciais reais não disponibilizadas no repositório.

O ambiente foi desenvolvido para fins acadêmicos e utiliza HTTP em laboratório.

## 1.6 Testes realizados

- [x] Comunicação entre as máquinas virtuais.
- [x] Resolução dos domínios.
- [x] Acesso ao frontend.
- [x] Autenticação do backend.
- [x] CRUD completo de marcas.
- [x] CRUD completo de automóveis.
- [x] Integração entre frontend, backend e banco de dados.

---

# 2. Segunda Etapa — Implantação em Nuvem

## 2.1 Objetivo

A segunda etapa do projeto consiste na migração da infraestrutura local para um ambiente de computação em nuvem, disponibilizando a aplicação AutoReview através da Internet.

Foram preservadas as funcionalidades originais do sistema e a estrutura do banco de dados MariaDB.

A infraestrutura em nuvem é composta por uma máquina virtual responsável pelo servidor WEB e um serviço gerenciado responsável pelo banco de dados.

## 2.2 Infraestrutura utilizada

### Servidor WEB

| Componente | Configuração |
|---|---|
| Provedor | Microsoft Azure |
| Assinatura | Azure for Students |
| Grupo de recursos | AutoReview-RG |
| Máquina virtual | autoreview-web |
| Região | Spain Central |
| Sistema operacional | Debian 12 Bookworm |
| Tamanho da VM | Standard B2s v2 |
| Processador | 2 vCPUs |
| Memória RAM | 8 GiB |
| Arquitetura | x64 |
| IP público | 68.221.193.245 |
| Servidor WEB | Apache2 |
| Linguagem | PHP |
| Acesso remoto | SSH com chave RSA |

### Banco de dados

| Componente | Configuração |
|---|---|
| Provedor | MariaDB Cloud |
| Modalidade | Serverless |
| Plano | Foundation |
| Região | Dublin, Irlanda |
| SGBD | MariaDB |
| Banco de dados | autoreview |
| Porta de conexão | 4010 |
| Comunicação | PDO com TLS |
| Controle de acesso | Lista de IPs autorizados |

## 2.3 Endereços públicos

| Ambiente | Endereço | Acesso |
|---|---|---|
| Frontend | https://autoreview.servegame.com | Público |
| Backend | https://autoreview-admin.spaincentral.cloudapp.azure.com | Autenticado |

O frontend permite a consulta pública dos automóveis cadastrados.

O backend permite o gerenciamento dos registros mediante autenticação.

## 2.4 Arquitetura em nuvem

```mermaid
flowchart TD
    A["Cliente - Computador ou Celular"]
    B["Internet"]
    C["DNS No-IP"]
    D["DNS Azure"]

    A --> B
    B -.->|Consulta DNS| C
    B -.->|Consulta DNS| D

    subgraph Azure["Microsoft Azure - Spain Central"]
        E["VM autoreview-web"]
        F["Debian 12"]
        G["Apache2"]
        H["Frontend"]
        I["Backend - Autenticado"]
        J["PHP e PDO"]

        E --> F
        F --> G
        G --> H
        G --> I
        H --> J
        I --> J
    end

    B -->|HTTPS - Porta 443| E

    subgraph Database["MariaDB Cloud - Irlanda"]
        K[("Banco autoreview")]
        L["Tabela marcas"]
        M["Tabela carros"]

        K --- L
        K --- M
        L ---|1:N| M
    end

    J <-->|TLS - Porta 4010| K
```

## 2.5 Configuração do servidor WEB

O servidor WEB foi implantado em uma máquina virtual Debian no Microsoft Azure.

Foram instalados os seguintes pacotes:

```bash
apt-get update

apt-get install -y apache2 php libapache2-mod-php \
php-mysql mariadb-client git ca-certificates \
apache2-utils certbot python3-certbot-apache
```

O código-fonte foi obtido através do GitHub:

```bash
git clone https://github.com/JpRevolut/AutoReview.git
```

Os arquivos da aplicação foram distribuídos nos seguintes diretórios:

| Diretório | Finalidade |
|---|---|
| /opt/AutoReview | Repositório do projeto |
| /var/www/autoreview | Frontend |
| /var/www/autoreview-backend | Backend |
| /var/www/autoreview-config | Configuração privada da conexão |

## 2.6 Configuração do DNS

Foram utilizados dois serviços de resolução de nomes.

### No-IP

Responsável pelo domínio público do frontend.

| Configuração | Valor |
|---|---|
| Hostname | autoreview.servegame.com |
| Tipo de registro | A |
| Endereço IPv4 | 68.221.193.245 |

### Azure

Responsável pelo nome DNS público do backend, associado ao endereço IP público da máquina virtual.

| Configuração | Valor |
|---|---|
| Rótulo DNS | autoreview-admin |
| Região | Spain Central |
| Domínio | autoreview-admin.spaincentral.cloudapp.azure.com |

Os dois nomes públicos apontam para o mesmo servidor WEB.

## 2.7 VirtualHosts do Apache2

Foram configurados dois VirtualHosts para permitir a hospedagem dos sites no mesmo servidor.

| VirtualHost | DocumentRoot |
|---|---|
| Frontend | /var/www/autoreview |
| Backend | /var/www/autoreview-backend |

Os arquivos de configuração estão localizados em:

```text
/etc/apache2/sites-available/
```

Arquivos utilizados:

```text
autoreview.conf
autoreview-backend.conf
autoreview-le-ssl.conf
autoreview-backend-le-ssl.conf
```

Para verificar os VirtualHosts:

```bash
apache2ctl -S
```

Para verificar a sintaxe das configurações:

```bash
apache2ctl configtest
```

## 2.8 Certificados HTTPS

Os certificados digitais foram emitidos gratuitamente pelo Let's Encrypt utilizando o Certbot.

```bash
certbot --apache \
-d autoreview.servegame.com \
-d autoreview-admin.spaincentral.cloudapp.azure.com \
--redirect
```

As conexões HTTP são redirecionadas para HTTPS.

Para consultar os certificados:

```bash
certbot certificates
```

A utilização de HTTPS protege a comunicação entre o navegador e o servidor WEB, incluindo as credenciais utilizadas no painel administrativo.

## 2.9 Banco de dados como serviço — DBaaS

O banco de dados foi migrado para o MariaDB Cloud, utilizando a modalidade Serverless.

Diferentemente da primeira etapa, não é necessário manter uma máquina virtual exclusiva para o banco de dados, pois sua infraestrutura é gerenciada pelo provedor do serviço.

A comunicação entre o PHP e o MariaDB é realizada através do PDO, utilizando uma conexão protegida por TLS e verificação do certificado do servidor.

O acesso ao banco é limitado ao endereço IP autorizado da máquina virtual WEB.

A estrutura original do banco foi preservada, mantendo as tabelas carros e marcas e seu relacionamento.

## 2.10 Autenticação administrativa

O backend utiliza a autenticação Basic do Apache2, configurada através dos arquivos .htaccess e .htpasswd.

Configuração do arquivo .htaccess:

```apache
AuthType Basic
AuthName "AutoReview - Area Administrativa"
AuthUserFile /etc/apache2/autoreview.htpasswd
Require valid-user
```

O arquivo de senhas é armazenado fora dos diretórios públicos da aplicação.

As credenciais administrativas não são disponibilizadas no GitHub.

## 2.11 Portas e comunicação

| Porta | Protocolo | Finalidade |
|---|---|---|
| 22 | SSH | Administração remota da VM |
| 80 | HTTP | Redirecionamento para HTTPS |
| 443 | HTTPS | Acesso aos sites |
| 4010 | MariaDB com TLS | Conexão de saída para o banco remoto |

Não é necessário disponibilizar a porta 3306 na máquina virtual WEB, pois o banco de dados está hospedado em um serviço externo.

## 2.12 Etapas da implantação

1. Criação do grupo de recursos no Microsoft Azure.
2. Criação da máquina virtual Debian.
3. Configuração do acesso remoto por SSH.
4. Instalação do Apache2, PHP e cliente MariaDB.
5. Clonagem do repositório GitHub.
6. Criação do serviço MariaDB Cloud.
7. Configuração da lista de IPs autorizados.
8. Importação da estrutura SQL.
9. Configuração da conexão PHP com o banco remoto.
10. Configuração dos domínios públicos.
11. Configuração dos VirtualHosts.
12. Emissão dos certificados HTTPS.
13. Configuração da autenticação administrativa.
14. Realização dos testes de funcionamento pela Internet.

## 2.13 Segurança

- Autenticação SSH utilizando chave RSA.
- Autenticação administrativa com .htaccess e .htpasswd.
- Certificados digitais Let's Encrypt.
- Comunicação WEB utilizando HTTPS.
- Comunicação com o banco de dados utilizando TLS.
- Restrição de acesso ao MariaDB pelo IP autorizado.
- Consultas preparadas utilizando PDO.
- Credenciais armazenadas fora dos diretórios públicos.
- Proteção de arquivos sensíveis contra publicação no GitHub.

Como melhoria adicional, recomenda-se restringir a porta SSH aos endereços IP autorizados.

## 2.14 Testes realizados

- [x] Conexão SSH com a máquina virtual.
- [x] Funcionamento do Apache2.
- [x] Funcionamento do PHP.
- [x] Conexão com o MariaDB Cloud.
- [x] Resolução dos domínios públicos.
- [x] Funcionamento dos certificados HTTPS.
- [x] Acesso público ao frontend.
- [x] Autenticação no backend.
- [x] Cadastro de marcas.
- [x] Edição de marcas.
- [x] Exclusão de marcas.
- [x] Cadastro de automóveis.
- [x] Edição de automóveis.
- [x] Exclusão de automóveis.
- [x] Atualização dos dados no frontend.
- [x] Acesso por dispositivos externos.

---

# 3. Banco de dados

O banco de dados autoreview possui duas tabelas, utilizadas nas duas etapas do projeto.

## 3.1 Tabela marcas

| Campo | Tipo | Restrição |
|---|---|---|
| id | INT | Chave primária e AUTO_INCREMENT |
| nome | VARCHAR(100) | NOT NULL |

## 3.2 Tabela carros

| Campo | Tipo | Restrição |
|---|---|---|
| id | INT | Chave primária e AUTO_INCREMENT |
| nome | VARCHAR(100) | NOT NULL |
| nota | DECIMAL(3,1) | Entre 0 e 10 e NOT NULL |
| marca_id | INT | Chave estrangeira e NOT NULL |

O relacionamento entre marcas e carros é de um para muitos (1:N).

Uma marca pode possuir vários carros, enquanto cada carro pertence a uma única marca.

## 3.3 Diagrama Entidade-Relacionamento (DER)

![DER do AutoReview](confs-mysql/DER.png)

## 3.4 Estrutura SQL

```sql
CREATE DATABASE autoreview;

USE autoreview;

CREATE TABLE marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE carros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    nota DECIMAL(3,1) NOT NULL,
    marca_id INT NOT NULL,
    CHECK (nota BETWEEN 0 AND 10),
    FOREIGN KEY (marca_id) REFERENCES marcas(id)
);
```

O arquivo SQL também está disponível em:

[estrutura.sql](confs-mysql/estrutura.sql)

---

# 4. Comparação entre as etapas

| Característica | Primeira etapa | Segunda etapa |
|---|---|---|
| Infraestrutura | VirtualBox | Microsoft Azure |
| Virtualização | Local | Nuvem |
| Servidor WEB | VM Debian local | VM Debian na Azure |
| Banco de dados | MariaDB em VM local | MariaDB Cloud |
| Gerenciamento do banco | Manual | Serviço gerenciado |
| Rede | Rede interna | Internet |
| DNS | Arquivo /etc/hosts | No-IP e Azure |
| Acesso | Ambiente local | Acesso remoto |
| Protocolo WEB | HTTP | HTTPS |
| Comunicação com banco | PDO | PDO com TLS |
| Autenticação | Apache Basic | Apache Basic com HTTPS |
| Disponibilidade | Ambiente de laboratório | Internet, enquanto os serviços estiverem ativos |

---

# 5. Estrutura do projeto

```text
AutoReview/
├── apresentações/
│   └── AutoReview_Apresentação.pptx
├── config/
│   └── conexao.exemplo.php
├── confs-apache2/
│   ├── apache2.conf
│   ├── autoreview.conf
│   └── autoreview-backend.conf
├── confs-mysql/
│   ├── 50-server.cnf
│   ├── DER.png
│   └── estrutura.sql
├── site-backend/
│   ├── .htaccess
│   ├── index.php
│   ├── carros.php
│   ├── marcas.php
│   └── style.css
├── site-frontend/
│   ├── index.php
│   └── style.css
├── .gitignore
└── README.md
```

| Diretório | Descrição |
|---|---|
| confs-apache2 | Configurações do Apache2 e VirtualHosts locais |
| confs-mysql | Configuração do MariaDB, estrutura SQL e DER |
| site-frontend | Arquivos do site público |
| site-backend | Arquivos do painel administrativo |
| config | Exemplo de conexão com o banco |
| apresentações | Apresentação do projeto |

---

# 6. Apresentação

[Slides do AutoReview](apresentações/AutoReview_Apresentação.pptx)

---

# 7. Conclusão

O desenvolvimento do AutoReview possibilitou a aplicação prática dos conhecimentos adquiridos na disciplina de Instalação e Configuração de Servidores.

Na primeira etapa, foi implementada uma infraestrutura local utilizando três máquinas virtuais Debian, permitindo compreender conceitos de virtualização, configuração de redes, servidores WEB e bancos de dados.

Na segunda etapa, a aplicação foi migrada para a nuvem utilizando Microsoft Azure e MariaDB Cloud, permitindo seu acesso pela Internet através de domínios públicos e conexões HTTPS.

A migração preservou as funcionalidades originais da aplicação e demonstrou a integração entre serviços de computação em nuvem, administração de servidores Linux, DNS, segurança e banco de dados como serviço.

> Os serviços em nuvem foram provisionados para fins acadêmicos e poderão ser desativados após a avaliação do projeto.

---

# 8. Informações acadêmicas

**Instituição:** Instituto Federal de Educação, Ciência e Tecnologia do Rio Grande do Norte - IFRN.

**Disciplina:** Instalação e Configuração de Servidores (ICS).

**Aluno:** João Pedro Nascimento da Silva.

**Ano:** 2026.
