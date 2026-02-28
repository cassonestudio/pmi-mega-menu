# PMI Mega Menu

[![WordPress Plugin Version](https://img.shields.io/wordpress/plugin/v/pmi-mega-menu?logo=wordpress)](https://wordpress.org/plugins/pmi-mega-menu/)
[![WordPress Plugin Tested](https://img.shields.io/wordpress/plugin/tested/pmi-mega-menu?logo=wordpress)](https://wordpress.org/plugins/pmi-mega-menu/)
[![WordPress Plugin Rating](https://img.shields.io/wordpress/plugin/rating/pmi-mega-menu?logo=wordpress)](https://wordpress.org/plugins/pmi-mega-menu/)
[![License](https://img.shields.io/github/license/cassonestudio/pmi-mega-menu)](https://github.com/cassonestudio/pmi-mega-menu/blob/main/LICENSE.txt)
[![GitHub issues](https://img.shields.io/github/issues/cassonestudio/pmi-mega-menu)](https://github.com/cassonestudio/pmi-mega-menu/issues)
[![GitHub stars](https://img.shields.io/github/stars/cassonestudio/pmi-mega-menu)](https://github.com/cassonestudio/pmi-mega-menu/stargazers)

Transforme o menu do seu WordPress em um Mega Menu premium, editável diretamente no Gutenberg, com foco em mobile e acessibilidade.

Página do plugin: [https://cassonestudio.com.br/plugins/pmi-mega-menu/](https://cassonestudio.com.br/plugins/pmi-mega-menu/)

## Pilares Principais

### Editor de Blocos
Edite o conteúdo do seu menu diretamente no editor de blocos do WordPress. Adicione colunas, imagens, links e qualquer bloco que desejar.

### Mobile First
Construído para dispositivos móveis desde o primeiro dia. Transições de acordeão suaves, sem depender de interação por hover.

### WCAG 2.1
Suporte completo a ARIA e navegação por teclado. Fechar com ESC, clicar fora para fechar, e foco gerenciado automaticamente.

### Cache Transient
Cache de HTML via Transients API do WordPress. Carregamento rápido mesmo com conteúdo complexo e múltiplos painéis.

## Funcionalidades

- Painéis Gutenberg (CPT) para o conteúdo do dropdown
- Configuração por item de menu: colunas, largura, alinhamento e trigger
- Itens de menu enriquecidos: ícones (dashicons), badges, imagem e subtítulo
- Animações de abertura: fade, fade-up, fade-down, slide-up, slide-down, scale
- Sistema de skins CSS automático por tema
- 100% compatível com `wp_nav_menu()` nativo
- Injeção seletiva via filtros WordPress
- Sem dependência de jQuery (Vanilla JS)
- Hooks para extensibilidade
- Código aberto sob licença GPLv2+

## Como Funciona

1. **Ative por Item de Menu**
   Vá em Aparência → Menus e ative a opção Mega Menu em qualquer link de nível 1 do seu menu.

2. **Crie um Painel**
   Crie um novo painel via o Custom Post Type dedicado. Adicione colunas, links, imagens e qualquer bloco Gutenberg.

3. **Vincule e Publique**
   Selecione seu painel nas configurações do item de menu e salve.

## Instalação

### Instalação Automática (Recomendado)
1. No painel do WordPress, vá para Plugins → Adicionar Novo
2. Pesquise por "PMI Mega Menu"
3. Clique em "Instalar agora" e depois "Ativar"

### Instalação Manual
1. Envie a pasta `pmi-mega-menu` para `wp-content/plugins/`
2. Ative o plugin em "Plugins"
3. Crie um painel em "Mega Menu" (no admin)
4. Vá em "Aparência > Menus" e, em um item de 1º nível, habilite Mega Menu e selecione o painel

## Requisitos

- WordPress 6.0+
- PHP 7.4+
- Navegador moderno (para o admin)

## Hooks Disponíveis

```php
// Customize args do CPT de painéis
add_filter('pmi_mm_panel_cpt_args', 'my_custom_cpt_args');

// Adicione mais ícones
add_filter('pmi_mm_available_icons', 'my_custom_icons');

// Customize HTML do painel
add_filter('pmi_mm_panel_html', 'my_custom_panel_html', 10, 2);

// Customize settings do item
add_filter('pmi_mm_item_settings', 'my_custom_settings', 10, 2);

// Adicione classes customizadas
add_filter('pmi_mm_item_classes', 'my_custom_classes');

// Customize JS settings
add_filter('pmi_mm_script_settings', 'my_custom_js_settings');

// Adicione skins por tema
add_action('pmi_mm_enqueue_skin', 'my_custom_skin', 10, 2);

// Ação ao invalidar cache
add_action('pmi_mm_cache_invalidated', 'my_cache_invalidation');

// Ação ao limpar todos os caches
add_action('pmi_mm_all_caches_cleared', 'my_clear_caches');
```

## Desenvolvimento

### Estrutura do Plugin

```
pmi-mega-menu/
├── pmi-mega-menu.php     # Arquivo principal
├── inc/
│   ├── class-pmi-mega-menu.php      # Classe principal
│   ├── class-pmi-mm-panel-cpt.php   # CPT de painéis
│   ├── class-pmi-mm-menu-fields.php # Campos do menu
│   ├── class-pmi-mm-panel-render.php# Render + Cache
│   └── class-pmi-mm-integration.php# Integração WP
├── assets/
│   ├── css/
│   │   ├── mega-menu.css    # Estilos principais
│   │   ├── admin.css        # Estilos admin
│   │   └── skins/          # Skins por tema
│   └── js/
│       └── mega-menu.js    # Scripts frontend
├── languages/
│   └── pmi-mega-menu.pot   # Traduções
├── readme.txt               # Documentação WordPress
├── CHANGELOG.md            # Histórico de alterações
└── LICENSE.txt              # Licença GPLv2
```

### Contribuindo

1. Fork o repositório
2. Crie uma branch (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas alterações (`git commit -m 'Add nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

### Testes

Para rodar testes locais, certifique-se de ter:
- WordPress local (WP Local, Docker, etc.)
- PHP 7.4+

## Suporte

- [Fórum do WordPress](https://wordpress.org/support/plugin/pmi-mega-menu/)
- [GitHub Issues](https://github.com/cassonestudio/pmi-mega-menu/issues)
- [Documentação](https://cassonestudio.com.br/plugins/pmi-mega-menu/)

## Licença

Este plugin é software livre e você pode redistribuí-lo e/ou modificá-lo sob os termos da GNU General Public License conforme publicada pela Free Software Foundation, versão 2 da Licença.

Veja [LICENSE.txt](LICENSE.txt) para mais informações.

## Créditos

Desenvolvido por [Cassone Studio](https://cassonestudio.com.br/)

---

<p align="center">
  Feito com ❤️ para a comunidade WordPress
</p>
