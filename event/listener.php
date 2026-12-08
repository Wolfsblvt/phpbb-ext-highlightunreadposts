<?php

namespace wolfsblvt\highlightunreadposts\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    private $config;
    private $template;
    private $user;

    public function __construct(\phpbb\config\config $config, \phpbb\template\template $template, \phpbb\user $user)
    {
        $this->config = $config;
        $this->template = $template;
        $this->user = $user;

        $this->user->add_lang_ext('wolfsblvt/highlightunreadposts', 'info_acp_highlightunreadposts');
    }

    public static function getSubscribedEvents()
    {
        return [
            'core.acp_board_config_edit_add' => 'add_board_setting',
            'core.page_header' => 'assign_template_vars',
        ];
    }

    public function add_board_setting($event)
    {
        if ($event['mode'] !== 'post')
        {
            return;
        }

        $display_vars = $event['display_vars'];
        $setting = [
            'lang' => 'HIGHLIGHTUNREADPOSTS_COLOR',
            'validate' => 'color',
            'type' => 'text:7:7',
            'explain' => true,
        ];
        $vars = [];
        $inserted = false;
        foreach ($display_vars['vars'] as $name => $definition)
        {
            if (!$inserted && $definition === 'ACP_SUBMIT_CHANGES')
            {
                $vars['wolfsblvt.highlightunreadposts.color'] = $setting;
                $inserted = true;
            }

            $vars[$name] = $definition;
        }

        if (!$inserted)
        {
            $vars['wolfsblvt.highlightunreadposts.color'] = $setting;
        }

        $display_vars['vars'] = $vars;

        $event['display_vars'] = $display_vars;
    }

    public function assign_template_vars()
    {
        $this->template->assign_var('HIGHLIGHTUNREADPOSTS_COLOR', $this->config['wolfsblvt.highlightunreadposts.color']);
    }
}
