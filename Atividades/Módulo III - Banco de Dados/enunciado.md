# Orientações da Atividade Aplicada

## Situação-problema

### Você foi contratado para organizar o banco de dados de uma pequena papelaria do seu bairro. Atualmente, o controle é feito em caderno, contendo informações sobre:
- Clientes
- Produtos
- Vendas realizadas

### Porém, o dono relatou alguns problemas:
- Não consegue saber quais clientes compram mais
- Não sabe quais produtos vendem mais
- Tem dificuldade em consultar vendas por data

### Para desenvolver a atividade, considere que:
- Um cliente pode realizar várias compras
- Cada venda está associada a um cliente
- Uma venda pode envolver um ou mais produtos
- Os produtos possuem preços e podem ser vendidos em diferentes quantidades
- Cada venda deve ter uma data registrada

## Orientações
- Com base na situação descrita:

### Escreva os comandos SQL para criar as tabelas que você definiu:
- Utilize CREATE TABLE
- Defina tipos de dados coerentes
- Inclua pelo menos 1 chave estrangeira

### Insira (INSERT INTO) dados fictícios nas tabelas criadas, sendo pelo menos:
- 3 clientes
- 4 produtos (com valores diferentes)
- 5 vendas (relacionando clientes e produtos)
- OBS.: Os dados devem fazer sentido (ex: valores coerentes, datas possíveis).

### Elabore consultas SQL (SELECT) que respondam:
- Liste todos os clientes cadastrados
- Mostre os produtos com preço acima de um valor definido por você
- Liste todas as vendas realizadas
- Mostre o nome do cliente e o produto comprado em cada venda
- Qual cliente realizou mais compras?
