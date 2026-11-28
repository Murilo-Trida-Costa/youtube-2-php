🎬 Gerenciador de Vídeos do YouTube

Um sistema web desenvolvido para salvar, organizar e gerenciar URLs de vídeos do YouTube de forma prática e centralizada. O projeto implementa um ciclo completo de operações CRUD (Create, Read, Update, Delete), permitindo que o usuário mantenha sua própria curadoria de conteúdos favoritos.

🎯 Sobre o Projeto

Muitas vezes encontramos vídeos interessantes no YouTube — como aulas, tutoriais, palestras ou entretenimento — e acabamos perdendo os links em meio a várias abas abertas ou histórico de navegação. Esta aplicação resolve esse problema oferecendo um ambiente dedicado para armazenar e administrar esses links.

✨ Funcionalidades Principais

Cadastro (Create): Adição de novas URLs de vídeos do YouTube com título e identificação personalizada.

Listagem e Visualização (Read): Exibição organizada de todos os vídeos salvos no banco de dados para acesso rápido.

Edição (Update): Atualização das informações ou substituição do link de um vídeo já cadastrado.

Exclusão (Delete): Remoção de vídeos que não são mais necessários na lista.

🛠️ Tecnologias Utilizadas

PHP: Linguagem principal utilizada no desenvolvimento do back-end e regras de negócio.

MySQL: Sistema de gerenciamento de banco de dados relacional responsável pela persistência das informações.

PDO (PHP Data Objects): Camada de abstração utilizada para realizar a conexão segura com o banco de dados, garantindo proteção contra SQL Injection através de Prepared Statements.

HTML5 & CSS3: Estruturação e estilização das interfaces de usuário.

🏗️ Arquitetura do Projeto (MVC)

O código foi estruturado seguindo o padrão de arquitetura MVC (Model-View-Controller), visando a separação de responsabilidades, facilidade de manutenção e escalabilidade:

Model: Responsável pela comunicação direta com o banco de dados MySQL via PDO, executando as consultas e manipulando os dados dos vídeos.

View: Camada de apresentação, contendo as telas e formulários com os quais o usuário interage.

Controller: Atua como intermediário, recebendo as requisições do usuário, processando os dados junto ao Model e devolvendo a resposta adequada para a View.

💡 Aprendizados e Boas Práticas

Durante o desenvolvimento deste projeto, foram aplicados conceitos fundamentais do desenvolvimento web moderno com PHP, incluindo:

Programação Orientada a Objetos (POO).

Segurança na manipulação de dados com PDO.

Organização limpa de diretórios e rotas seguindo o padrão MVC.