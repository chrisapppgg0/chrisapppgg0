### 1. Indicadores Principais (Cards de Topo / KPIs)
Estes são os números rápidos que o vendedor precisa ver assim que faz o login.

* **Faturamento Total (Total Revenue):**
  * **Como calculamos:** Soma da coluna `total` na tabela `order_items`.
  * **Filtros obrigatórios:** `vendor_id = auth()->user()->vendor_shop->id` e `item_status` indicando que a venda foi concretizada (ex: diferente de 'cancelled' ou 'pending').

* **Pedidos Pendentes (Pending Orders):**
  * **Como calculamos:** Contagem de registros na tabela `order_items`.
  * **Filtros obrigatórios:** `vendor_id` do vendedor logado e `item_status = 'pending'`. Isso é crucial para o vendedor saber o que precisa ser despachado.

* **Produtos Ativos (Active Products):**
  * **Como calculamos:** Contagem na tabela `products`.
  * **Filtros obrigatórios:** `vendor_id` do vendedor logado e `product_status = 1`.

* **Cupons Ativos (Active Coupons):**
  * **Como calculamos:** Contagem na tabela `coupons`.
  * **Filtros obrigatórios:** `vendor_id` do vendedor logado, `coupon_status = 1` e `expiration_date` maior que o dia atual.

---

### 2. Alertas e Listagens Rápidas (Corpo do Dashboard)
Esses elementos ajudam na operação diária e prevenção de problemas.

* **Alerta de Estoque Baixo (Low Stock Alert):**
  * **O que mostrar:** Uma lista simples com o `product_name` e a `product_quantity` atual.
  * **Como calculamos:** Consulta na tabela `products` onde o `product_quantity` seja menor ou igual a um limite (por exemplo, 5 ou 10 unidades), ordenado pelos que têm menos estoque.

* **Últimos Pedidos (Recent Orders):**
  * **O que mostrar:** Uma pequena tabela listando as últimas 5 vendas do vendedor.
  * **Como calculamos:** Consulta na tabela `order_items` (com eager loading do `product` e do `order` principal para pegar o `order_number`) ordenada pelo `created_at` de forma decrescente.

---

### 3. Considerações Arquiteturais

* **Tabela `vendor_shop`:** Como o nosso relacionamento central dita que `products.vendor_id`, `order_items.vendor_id` e `coupons.vendor_id` apontam para o `vendor_shop.id`, precisamos garantir que o usuário autenticado (role 'vendor') tenha uma loja ativa no model `VendorShop` antes de carregar esses dados.
