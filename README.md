# AutoReview

## Sobre o projeto

O AutoReview é uma aplicação WEB para gerenciamento e consulta de avaliações de automóveis, desenvolvida para a disciplina de Instalação e Configuração de Servidores (ICS) do IFRN.

## Funcionalidades

- CRUD completo de marcas.
- CRUD completo de automóveis.
- Avaliações de 0 a 10.
- Consulta pública das avaliações.
- Autenticação do painel administrativo.

## Tecnologias utilizadas

- Debian Linux
- Oracle VirtualBox
- Apache2
- MariaDB
- PHP e PDO
- SQL
- HTML e CSS
- Bootstrap
- SSH
- Git e GitHub

## Arquitetura

A aplicação utiliza três máquinas virtuais Debian no VirtualBox.

| Máquina virtual | Endereço IP interno | Função |
|---|---|---|
| Cliente | 192.168.100.100 | Navegador WEB |
| WEB | 192.168.100.10 | Apache2 e PHP |
| Database | 192.168.100.20 | MariaDB |

As máquinas virtuais estão conectadas à rede interna rede_ics, utilizando a sub-rede 192.168.100.0/24.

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

## Configuração de rede

### VM Cliente

| Interface | Modo | IPv4 |
|---|---|---|
| enp0s3 | Rede interna | 192.168.100.100/24 |
| enp0s8 | NAT | Automático via DHCP |

A interface enp0s3 permite a comunicação com os servidores.

A interface enp0s8 permite o acesso à internet para carregar recursos externos, como o Bootstrap.

### Resolução de nomes

Arquivo /etc/hosts da VM Cliente:

```text
192.168.100.10 autoreview.com.br
192.168.100.10 autoreview.backend.biz
```

## Sites da aplicação

### Frontend

http://autoreview.com.br

Site público destinado à consulta dos automóveis, suas marcas e avaliações.

### Backend

http://autoreview.backend.biz

Painel administrativo destinado ao gerenciamento de marcas e automóveis, protegido pela autenticação Basic do Apache2.

Os dois sites são hospedados no mesmo servidor WEB através de VirtualHosts.

## Banco de dados

O banco autoreview possui duas tabelas:

### marcas

| Campo | Tipo | Restrição |
|---|---|---|
| id | INT | Chave primária e AUTO_INCREMENT |
| nome | VARCHAR(100) | NOT NULL |

### carros

| Campo | Tipo | Restrição |
|---|---|---|
| id | INT | Chave primária e AUTO_INCREMENT |
| nome | VARCHAR(100) | NOT NULL |
| nota | DECIMAL(3,1) | Entre 0 e 10 |
| marca_id | INT | Chave estrangeira e NOT NULL |

O relacionamento entre marcas e carros é de um para muitos (1:N).

Uma marca pode possuir vários carros, enquanto cada carro pertence a uma única marca.

### Diagrama Entidade-Relacionamento (DER)

![DER do AutoReview](confs-mysql/DER.png)

## Estrutura do projeto

- confs-apache2: configurações do Apache2 e VirtualHosts.
- confs-mysql: configuração do MariaDB, estrutura SQL e DER.
- site-frontend: arquivos do site público.
- site-backend: arquivos do painel administrativo.
- config: exemplo de conexão com o banco.
- apresentações: apresentação do projeto.

## Implantação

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
11. Configurar a autenticação do backend com htaccess e htpasswd.
12. Configurar os domínios no arquivo /etc/hosts da VM Cliente.
13. Acessar os sites pelo navegador da VM Cliente.

## Segurança

- Autenticação Basic do Apache2.
- Consultas preparadas utilizando PDO.
- Usuário do banco com permissões limitadas.
- Arquivo de conexão fora dos diretórios públicos.
- Credenciais reais não disponibilizadas no repositório.

O ambiente foi desenvolvido para fins acadêmicos e utiliza HTTP em laboratório.

## Testes realizados

- Comunicação entre as máquinas virtuais.
- Resolução dos domínios.
- Acesso ao frontend.
- Autenticação do backend.
- Cadastro, consulta, atualização e exclusão de marcas.
- Cadastro, consulta, atualização e exclusão de carros.
- Integração entre frontend, backend e banco de dados.

## Apresentação

[Slides do AutoReview](apresentações/AutoReview_Apresentação.pptx)

## Informações acadêmicas

**Instituição:** Instituto Federal de Educação, Ciência e Tecnologia do Rio Grande do Norte - IFRN.

**Disciplina:** Instalação e Configuração de Servidores (ICS).

**Aluno:** João Pedro Nascimento da Silva.

**Ano:** 2026.
