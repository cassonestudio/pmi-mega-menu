<?php
/**
 * PMI Mega Menu - Admin Page
 */

if (!defined('ABSPATH')) exit;

class PMI_MM_Admin_Page {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_page'));
    }

    public function add_admin_page() {
        add_submenu_page(
            'edit.php?post_type=pmi_mega_panel',
            __('Quick Start', 'pmi-mega-menu'),
            __('🚀 Quick Start', 'pmi-mega-menu'),
            'manage_options',
            'pmi-mega-menu-tutorial',
            array($this, 'render_page')
        );
    }

    public function render_page() {
        ?>
        <style>
        .pmi-wrap {max-width: 1000px; margin: 20px 20px 0 0;}
        .pmi-hero {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .pmi-hero-icon {
            width: 60px; height: 60px;
            background: white;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; font-weight: bold; color: #1e3a5f;
        }
        .pmi-hero h1 {margin: 0 0 5px; font-size: 24px; color: #fff;}
        .pmi-hero p {margin: 0; opacity: 0.9; color: #e0e0e0;}
        
        .pmi-cards {display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 25px;}
        .pmi-card {
            flex: 1; min-width: 280px;
            background: white;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .pmi-card-num {
            width: 32px; height: 32px;
            background: #1e3a5f;
            color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 14px;
            margin-bottom: 12px;
        }
        .pmi-card h3 {margin: 0 0 10px; font-size: 16px; color: #1e3a5f;}
        .pmi-card p {margin: 0 0 15px; color: #666; font-size: 14px; line-height: 1.5;}
        
        .pmi-btn {
            display: inline-block; padding: 8px 16px;
            background: #1e3a5f; color: white;
            text-decoration: none; border-radius: 4px;
            font-size: 14px;
        }
        .pmi-btn:hover {background: #2d5a87; color: white;}
        
        .pmi-table-wrap {background: white; border: 1px solid #e1e1e1; border-radius: 8px; overflow: hidden;}
        .pmi-table {width: 100%; border-collapse: collapse;}
        .pmi-table th {background: #f6f7f7; padding: 12px 15px; text-align: left; font-weight: 600; font-size: 13px; border-bottom: 1px solid #e1e1e1;}
        .pmi-table td {padding: 12px 15px; border-bottom: 1px solid #f0f0f0; font-size: 13px;}
        .pmi-table tr:last-child td {border-bottom: none;}
        .pmi-table code {background: #f6f7f7; padding: 2px 6px; border-radius: 3px; font-size: 12px;}
        
        .pmi-tips {background: #fff8e5; border: 1px solid #f0d9a0; border-radius: 8px; padding: 20px; margin-top: 25px;}
        .pmi-tips h3 {margin: 0 0 12px; font-size: 15px; color: #996600;}
        .pmi-tips ul {margin: 0; padding-left: 20px;}
        .pmi-tips li {margin: 6px 0; color: #665500; font-size: 14px;}
        
        .pmi-features {display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 15px;}
        .pmi-feature {background: #f6f7f7; padding: 15px; border-radius: 6px; text-align: center;}
        .pmi-feature span {font-size: 24px; display: block; margin-bottom: 8px;}
        .pmi-feature strong {font-size: 12px; color: #444;}
        </style>
        
        <div class="pmi-wrap">
            <div class="pmi-hero">
                <div class="pmi-hero-icon">M</div>
                <div>
                    <h1>PMI Mega Menu</h1>
                    <p>Configure um Mega Menu profissional em 3 passos simples</p>
                </div>
            </div>
            
            <div class="pmi-cards">
                <div class="pmi-card">
                    <div class="pmi-card-num">1</div>
                    <h3>Crie o Painel</h3>
                    <p>Crie um painel com o conteúdo que aparecerá no dropdown. Use blocos Gutenberg (Colunas, Imagens, Links).</p>
                    <a href="<?php echo admin_url('post-new.php?post_type=pmi_mega_panel'); ?>" class="pmi-btn">➕ Criar Painel</a>
                </div>
                
                <div class="pmi-card">
                    <div class="pmi-card-num">2</div>
                    <h3>Configure o Menu</h3>
                    <p>Vá em <strong>Aparência → Menus</strong>. Expanda um item de primeiro nível e ative "Enable Mega Menu".</p>
                    <a href="<?php echo admin_url('nav-menus.php'); ?>" class="pmi-btn">📋 Ir para Menus</a>
                </div>
                
                <div class="pmi-card">
                    <div class="pmi-card-num">3</div>
                    <h3>Personalize</h3>
                    <p>Escolha o painel criado, defina colunas, ícones, badges e animações. Salve o menu!</p>
                    <div class="pmi-features">
                        <div class="pmi-feature"><span>🎨</span><strong>Ícones</strong></div>
                        <div class="pmi-feature"><span>🏷️</span><strong>Badges</strong></div>
                        <div class="pmi-feature"><span>🖼️</span><strong>Imagens</strong></div>
                        <div class="pmi-feature"><span>✨</span><strong>Animações</strong></div>
                    </div>
                </div>
            </div>
            
            <h2>Configurações do Mega Menu</h2>
            <div class="pmi-table-wrap">
                <table class="pmi-table">
                    <thead>
                        <tr>
                            <th>Opção</th>
                            <th>Descrição</th>
                            <th>Valores</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td><strong>Enable Mega Menu</strong></td><td>Ativa o mega menu</td><td>checkbox</td></tr>
                        <tr><td><strong>Mega Menu Panel</strong></td><td>Seleciona o painel de conteúdo</td><td>dropdown</td></tr>
                        <tr><td><strong>Width</strong></td><td>Largura do dropdown</td><td><code>auto</code> <code>container</code> <code>full</code> <code>custom</code></td></tr>
                        <tr><td><strong>Columns (desktop)</strong></td><td>Colunas no desktop</td><td>2 a 6</td></tr>
                        <tr><td><strong>Columns (tablet)</strong></td><td>Colunas no tablet</td><td>1 a 4</td></tr>
                        <tr><td><strong>Align</strong></td><td>Alinhamento</td><td><code>left</code> <code>center</code> <code>right</code></td></tr>
                        <tr><td><strong>Desktop trigger</strong></td><td>Como abre no desktop</td><td><code>click</code> <code>hover</code> <code>both</code></td></tr>
                        <tr><td><strong>Icon</strong></td><td>Ícone do item</td><td>dashicons</td></tr>
                        <tr><td><strong>Badge text</strong></td><td>Badge de destaque</td><td>texto livre</td></tr>
                        <tr><td><strong>Opening animation</strong></td><td>Animação de abertura</td><td><code>fade</code> <code>slide</code> <code>scale</code></td></tr>
                    </tbody>
                </table>
            </div>
            
            <div class="pmi-tips">
                <h3>💡 Dicas Importantes</h3>
                <ul>
                    <li>O Mega Menu funciona apenas em itens de <strong>primeiro nível</strong> (não funciona em submenus)</li>
                    <li>Use o bloco "Colunas" no Gutenberg para criar layouts em grid</li>
                    <li>Crie quantos painéis quiser - cada item de menu pode ter um painel diferente</li>
                    <li>O conteúdo é cacheado automaticamente para melhor performance</li>
                </ul>
            </div>
            
            <p style="margin-top: 25px; color: #666; font-size: 13px;">
                <a href="https://wordpress.org/support/plugin/pmi-mega-menu/" target="_blank">📚 Suporte</a> &nbsp;|&nbsp; 
                <a href="https://wordpress.org/support/plugin/pmi-mega-menu/reviews/" target="_blank">⭐ Avaliar Plugin</a>
            </p>
        </div>
        <?php
    }
}

new PMI_MM_Admin_Page();
