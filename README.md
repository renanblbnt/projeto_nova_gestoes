# Portal de Autonegociação - Nova Gestões

Desafio técnico desenvolvido para o processo seletivo da Nova Gestões, focado na criação de um portal web de autonegociação de dívidas com autenticação simples e simulação de acordos em tempo real.

---

## 💡 Escolha da Tecnologia

Optei pelo PHP por conta da bagagem que tenho com a linguagem. Como o escopo da tarefa era claro e direto, preferi manter a simplicidade e focar em uma entrega estruturada e bem feita, sem a necessidade de sobrecarregar o projeto com as dezenas de arquivos e dependências que outra escolha poderia ter.

## 🚀 Arquitetura e Ambiente

O projeto foi estruturado seguindo o padrão MVC para garantir uma separação clara de responsabilidades, isolando as regras financeiras em uma camada de serviço e mantendo a apresentação limpa com Tailwind CSS e JavaScript nativo. Aproveitei para incluir práticas essenciais de segurança na base do código, como sanitização de inputs e proteção de sessões, mesmo lidando com dados estáticos na memória. Para facilitar a avaliação e evitar configurações locais complexas, dockerizei toda a aplicação, permitindo que o sistema e o servidor Apache rodem de forma isolada e previsível com um único comando.

## 🔮 Melhorias com Mais Tempo

Pensando em uma evolução para um ambiente de produção real, o próximo passo seria refatorar a arquitetura adicionando o padrão Repository, isolando completamente o acesso a um banco de dados relacional. Eu também focaria na componentização da interface — extraindo elementos que se repetem, como Header e Footer, para arquivos independentes, o que deixaria a manutenção do HTML muito mais ágil. Por fim, aprofundaria as camadas de segurança (como proteção CSRF nos formulários) e conectaria o sistema a APIs externas reais para processamento de pagamentos e geração de boletos autênticos.

---

## 🛠️ Como Executar o Projeto Localmente

Você pode rodar a aplicação de duas maneiras: utilizando o **Docker** (opção recomendada para garantir a consistência do ambiente) ou o servidor nativo do próprio PHP.

### Opção 1: Via Docker (Recomendado)
Certifique-se de ter o Docker e o Docker Compose instalados e rodando na sua máquina.

1. Abra o terminal na raiz do projeto (onde está o arquivo `docker-compose.yml`).
2. Execute o comando abaixo para construir a imagem e subir o container em segundo plano:
   ```
   docker-compose up -d --build
   ```
3. Abra o seu navegador e acesse: **http://localhost:8080**

### Opção 2: Via Servidor Embutido do PHP

Caso prefira rodar localmente sem o Docker, você precisará ter o PHP 8.0 (ou superior) configurado nas variáveis de ambiente da sua máquina.

1. Abra o terminal na raiz do projeto.
2. Inicie o servidor apontando diretamente para a pasta pública com o comando:

```
php -S localhost:8000 -t public
```

3. Abra o seu navegador e acesse: **http://localhost:8000**

---