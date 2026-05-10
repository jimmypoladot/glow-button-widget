<?php
/**
 * Plugin Name: Glow Button Widget
 * Description: Simple Elementor Glow Button Widget
 * Version: 1.0
 * Author: Rehman
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('elementor/widgets/register', function($widgets_manager) {

    class Glow_Button_Widget extends \Elementor\Widget_Base {

        public function get_name() {
            return 'glow_button';
        }

        public function get_title() {
            return 'Glow Button';
        }

        public function get_icon() {
            return 'eicon-button';
        }

        public function get_categories() {
            return ['general'];
        }

        protected function register_controls() {

            $this->start_controls_section(
                'content_section',
                [
                    'label' => 'Content',
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
            );

            $this->add_control(
                'button_text',
                [
                    'label' => 'Button Text',
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'Click Me',
                ]
            );

            $this->add_control(
                'button_link',
                [
                    'label' => 'Button Link',
                    'type' => \Elementor\Controls_Manager::URL,
                    'default' => [
                        'url' => '#',
                    ],
                ]
            );

            $this->end_controls_section();

            $this->start_controls_section(
                'style_section',
                [
                    'label' => 'Style',
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                ]
            );

            $this->add_control(
                'button_color',
                [
                    'label' => 'Button Color',
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'default' => '#ff00ff',
                ]
            );

            $this->add_control(
                'text_color',
                [
                    'label' => 'Text Color',
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'default' => '#ffffff',
                ]
            );

            $this->end_controls_section();
        }

        protected function render() {

            $settings = $this->get_settings_for_display();

            ?>

            <a href="<?php echo esc_url($settings['button_link']['url']); ?>"
               style="
               display:inline-block;
               padding:15px 30px;
               background:<?php echo esc_attr($settings['button_color']); ?>;
               color:<?php echo esc_attr($settings['text_color']); ?>;
               text-decoration:none;
               border-radius:10px;
               box-shadow:0 0 20px <?php echo esc_attr($settings['button_color']); ?>;
               transition:0.3s;
               ">
               <?php echo esc_html($settings['button_text']); ?>
            </a>

            <?php
        }
    }

    $widgets_manager->register(new Glow_Button_Widget());

});
