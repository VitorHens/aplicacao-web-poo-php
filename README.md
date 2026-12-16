# 💻 Aplicação Web com POO em PHP

Projeto web desenvolvido para praticar **Programação Orientada a Objetos em PHP**, reunindo diferentes módulos em uma única aplicação com formulários e processamento no back-end.

## Funcionalidades

- 🧍 Cálculo e classificação de IMC
- 📦 Controle de estoque de produtos
- 🎓 Cálculo de média e situação escolar
- 💰 Cálculo de salário
- 📐 Classificação, perímetro e área de triângulos

## Organização

A lógica é dividida nas classes `Pessoa`, `Produto`, `Nota`, `Funcionario` e `Triangulo`, explorando:

- atributos e métodos;
- encapsulamento;
- criação e uso de objetos;
- validação de dados;
- integração entre formulários HTML e PHP.

## Tecnologias

- PHP
- HTML5
- CSS3
- Bootstrap
- Slim Framework
- Composer
- Programação Orientada a Objetos

## Estrutura

O código principal está dentro da pasta `Projeto/`:

```text
Projeto/
├── public/          # Interface e ponto de entrada
├── src/             # Classes PHP
├── composer.json    # Dependências
└── composer.lock    # Versões das dependências
```

## Executar localmente

Na raiz do repositório, com PHP e Composer disponíveis, execute:

```bash
cd Projeto
composer install
php -S localhost:8080 -t public
```

Abra [a página inicial](http://localhost:8080/index.html). Os formulários usam caminhos relativos, sem depender do nome da pasta de instalação.

## Exemplo de uso

Em **Triângulo**, informe os lados `3`, `4` e `5`. A área esperada é 6, o perímetro é 12 e a classificação é escaleno. Com `1`, `2` e `3`, a aplicação informa que os lados não formam um triângulo.

[Formulário](Projeto/public/Triangulo.html) · [Rotas](Projeto/public/index.php) · [Classe Triangulo](Projeto/src/Triangulo.php)

## 🎯 Objetivo

Praticar a integração entre interface web e lógica orientada a objetos através de problemas cotidianos transformados em funcionalidades interativas.

Projeto desenvolvido durante a disciplina de PAW.

---

Desenvolvido por **Vitor Hens**.
