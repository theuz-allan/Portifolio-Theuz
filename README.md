# Portfólio — Matheus Allan

Site em HTML5 e CSS3 puros, estilo Dark Tech Premium com Liquid Glass. O formulário de contato salva as mensagens em MySQL por meio de PHP.

## Estrutura

```
portfolio/
├── index.html · sobre.html · tecnologias.html
├── projetos.html · formacao.html · contato.html
├── css/style.css
├── assets/img/
├── php/ (config.php, config.local.example.php, salvar_mensagem.php, .htaccess)
├── sql/ (banco.sql, .htaccess)
└── .gitignore
```

## Ver o site (sem formulário) com Live Server

1. Instale o VS Code e a extensão **Live Server** (Ritwick Dey).
2. Abra a pasta `portfolio`, clique com o botão direito em `index.html` e escolha **Open with Live Server**.

> É necessário estar online: fontes e ícones vêm de CDN. O Live Server não executa PHP.

## Rodar com o formulário (XAMPP)

1. Instale o XAMPP e ligue **Apache** e **MySQL**.
2. Coloque a pasta em `C:\xampp\htdocs\portfolio`.
3. Copie `php/config.local.example.php` para `php/config.local.php` e preencha os dados do seu banco.
4. No HeidiSQL ou phpMyAdmin, execute `sql/banco.sql` (troque a senha de exemplo antes).
5. Acesse `http://localhost/portfolio/contato.html` e envie um teste.
6. Veja as mensagens na tabela `mensagens`.

## Segurança

- **Nunca** envie senhas ao GitHub. `php/config.local.php` e `portfolio-config.php` estão no `.gitignore`.
- O PHP usa consultas preparadas, valida os dados no servidor, confere a origem do envio, usa campo isca anti-robô e limita 3 envios a cada 10 minutos por visitante (guarda só um hash do IP).
- Os `.htaccess` bloqueiam o acesso direto pelo navegador aos arquivos de configuração e à pasta `sql/`.

## Publicação

- **GitHub:** guarda o código. O GitHub Pages **não executa PHP**.
- **Hospedagem com PHP e MySQL** (necessária para o formulário):
  1. Crie o banco e o usuário pelo painel da hospedagem, com uma **senha nova**.
  2. No phpMyAdmin, selecione o banco e execute só a **Parte 1** do `sql/banco.sql`.
  3. Crie o arquivo `portfolio-config.php` **fora da pasta pública** (um nível acima de `public_html`), com o conteúdo do `config.local.example.php` preenchido. Se não for possível, crie `php/config.local.php` na pasta do site.
  4. Envie os arquivos do site por FTP ou pela integração com Git da hospedagem. Não envie a pasta `.git`.
  5. Ative o HTTPS (SSL) no painel e teste o formulário.
- Se a hospedagem usar Nginx, o `.htaccess` não vale. Guarde sempre a configuração em `portfolio-config.php` fora da pasta pública.

## Personalização

- Procure por `EDITAR` (Ctrl+Shift+F) para achar os campos que faltam, como instituições e datas em `formacao.html`.
- **Foto:** salve `assets/img/foto-perfil.jpg` e troque o `src` em `index.html` e `sobre.html`.
- **Capturas dos projetos:** salve em `assets/img/` e troque o bloco `.thumb` pela tag `<img>` indicada em `projetos.html`.