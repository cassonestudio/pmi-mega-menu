=== PMI Mega Menu ===
Contributors: cassonestudio
Tags: mega menu, menu, navigation, gutenberg, mobile-first, accessible
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 0.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://cassonestudio.com.br/

Transforme o menu do seu WordPress em um Mega Menu premium, editável diretamente no Gutenberg.

== Description ==

PMI Mega Menu é um plugin open-source que transforma o menu do seu WordPress em um Mega Menu moderno e profissional. Desenvolvido com foco em mobile-first, acessibilidade e alta performance.

Página do plugin: https://cassonestudio.com.br/plugins/pmi-mega-menu/
GitHub: https://github.com/cassonestudio/pmi-mega-menu

= Pilares Principais =

**Editor de Blocos**
Edite o conteúdo do seu menu diretamente no editor de blocos do WordPress. Adicione colunas, imagens, links e qualquer bloco que desejar.

**Mobile First**
Construído para dispositivos móveis desde o primeiro dia. Transições de acordeão suaves, sem depender de interação por hover.

**WCAG 2.1**
Suporte completo a ARIA e navegação por teclado. Fechar com ESC, clicar fora para fechar, e foco gerenciado automaticamente.

**Cache Transient**
Cache de HTML via Transients API do WordPress. Carregamento rápido mesmo com conteúdo complexo e múltiplos painéis.

= Funcionalidades =

* Painéis Gutenberg (CPT) para o conteúdo do dropdown
* Configuração por item de menu (nível 1): colunas, largura, alinhamento e trigger no desktop
* Itens de menu enriquecidos: ícones (dashicons), badges, imagem e subtítulo
* Animações de abertura: fade, fade-up, fade-down, slide-up, slide-down, scale
* Sistema de skins CSS automático por tema
* 100% compatível com wp_nav_menu() nativo
* Injeção seletiva via filtros WordPress
* Sem dependência de jQuery (Vanilla JS)
* Hooks para extensibilidade

= Como Funciona =

1. Ative por Item de Menu
Vá em Aparência → Menus e ative a opção Mega Menu em qualquer link de nível 1 do seu menu.

2. Crie um Painel
Crie um novo painel via o Custom Post Type dedicado. Adicione colunas, links, imagens e qualquer bloco Gutenberg.

3. Vincule e Publique
Selecione seu painel nas configurações do item de menu e salve.

== Installation ==

1. Envie a pasta `pmi-mega-menu` para `wp-content/plugins/`
2. Ative o plugin em "Plugins"
3. Crie um painel em "Mega Menu" (no admin)
4. Vá em "Aparência > Menus" e, em um item de 1º nível, habilite Mega Menu e selecione o painel

== Frequently Asked Questions ==

= Funciona com temas que usam walker customizado? =

Sim. O plugin injeta o markup do painel via filtro `walker_nav_menu_start_el`, sem exigir troca de walker.

= O painel aceita qualquer bloco Gutenberg? =

Sim, o conteúdo é renderizado via `the_content`.

= Como adicionar ícones aos itens de menu? =

Na configuração do item de menu, selecione um ícone da lista de dashicons disponíveis.

= Quais animações estão disponíveis? =

fade, fade-up, fade-down, slide-up, slide-down, scale e none.

= Quais hooks estão disponíveis? =

* `pmi_mm_panel_cpt_args` - Customize args do CPT de painéis
* `pmi_mm_available_icons` - Adicione mais ícones
* `pmi_mm_panel_html` - Customize HTML do painel
* `pmi_mm_item_settings` - Customize settings do item
* `pmi_mm_item_classes` - Adicione classes customizadas
* `pmi_mm_script_settings` - Customize JS settings
* `pmi_mm_enqueue_skin` - Adicione skins por tema
* `pmi_mm_cache_invalidated` - Ação ao invalidar cache
* `pmi_mm_all_caches_cleared` - Ação ao limpar todos os caches

== Screenshots ==

1. Campos do Mega Menu em Aparência > Menus
2. Exemplo de painel Gutenberg

== Changelog ==

= 0.2.0 =
* Reorganização do código em classes PHP (OOP)
* Adição de PHPDoc em todas as funções
* Sistema de hooks para extensibilidade
* Novos campos: ícones (40+ dashicons), badges, imagem e subtítulo
* Sistema de animações de abertura
* Arquivo .pot para traduções
* CSS/JS condicional (só carrega se há mega menus)
* Cache otimizado com verificação de menu
* Nova skin "midnight"

= 0.1.0 =
* Primeira versão pública
* CPT de painéis Gutenberg
* Campos no menu admin
* Render do painel
* CSS/JS mobile-first
* Cache transient
* Skin do tema site-pmi-2026

== Upgrade Notice =

= 0.2.0 =
Nova versão com múltiplas melhorias: código OOP, campos ricos (ícones, badges), animações e extensibilidade via hooks.

== License ==

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== External Resources ==

GitHub: https://github.com/cassonestudio/pmi-mega-menu
