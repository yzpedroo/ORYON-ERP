ESTILOS COMPARTILHADOS DO FRONTEND

shared.css contém variáveis de cores, tipografia, medidas e estilos base reutilizáveis por páginas futuras. Cada página deve carregar esta base e manter seu próprio arquivo CSS com seletores específicos, evitando regras genéricas que alterem outros formulários ou componentes.

A tela de login carrega este arquivo por meio de frontend/login/styles.css. Ao criar outra página, importe shared.css no ponto de entrada dela e mantenha seus estilos dentro do escopo da própria página.
