<?php

namespace Sellzy\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (! defined('ABSPATH')) exit;

class Hero extends Widget_Base
{

    public function get_name()
    {
        return 'sellzy-hero';
    }

    public function get_title()
    {
        return __('Sellzy Hero', 'sellzy');
    }

    public function get_icon()
    {
        return 'eicon-slider-full-screen';
    }

    public function get_categories()
    {
        return ['general'];
    }

    public function get_style_depends()
    {
        return ['sellzy-hero'];
    }

    public function get_script_depends()
    {
        return ['sellzy-hero'];
    }

    protected function register_controls()
    {

        $this->start_controls_section(
            'section_content',
            ['label' => __('Hero Settings', 'sellzy')]
        );

        $this->add_control(
            'hero_style',
            [
                'label'   => __('Hero Style', 'sellzy'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'style-1',
                'options' => [
                    'style-1' => 'Style 1',
                    'style-2' => 'Style 2',
                    'style-5' => 'Style 5',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $style    = $settings['hero_style'];

        $style_file = SELLZY_EL_PATH . 'widgets/hero/styles/' . $style . '.php';

        if (file_exists($style_file)) {
            include $style_file;
        } else {
            echo '<p>Sellzy Hero style not found.</p>';
        }
    }
}
