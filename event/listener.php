<?php

namespace wolfsblvt\highlightunreadposts\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    const CONFIG_KEY = 'wolfsblvt.highlightunreadposts.color';

    // A six-digit hex colour is what <input type="color"> submits and the only thing
    // safe to print into the page's <style> block.
    const COLOR_PATTERN = '/^#[0-9a-fA-F]{6}\z/';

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
            'core.validate_config_variable' => 'validate_color',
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
            'type' => 'color',
            'explain' => true,
        ];
        $vars = [];
        $inserted = false;
        foreach ($display_vars['vars'] as $name => $definition)
        {
            if (!$inserted && $definition === 'ACP_SUBMIT_CHANGES')
            {
                $vars[self::CONFIG_KEY] = $setting;
                $inserted = true;
            }

            $vars[$name] = $definition;
        }

        if (!$inserted)
        {
            $vars[self::CONFIG_KEY] = $setting;
        }

        $display_vars['vars'] = $vars;

        $event['display_vars'] = $display_vars;
    }

    /**
     * phpBB has no built-in "color" validator; unknown validators are handed to this event.
     */
    public function validate_color($event)
    {
        if ($event['config_name'] !== self::CONFIG_KEY)
        {
            return;
        }

        if (!self::is_valid_color($event['cfg_array'][self::CONFIG_KEY]))
        {
            $error = $event['error'];
            $error[] = $this->user->lang('HIGHLIGHTUNREADPOSTS_COLOR_INVALID');
            $event['error'] = $error;
        }
    }

    public function assign_template_vars()
    {
        // The stored value is printed into CSS, so check it again here: a value written by
        // an older version or directly into the database must not reach the page.
        // Without a valid value the stylesheet's default colour applies.
        $color = $this->config[self::CONFIG_KEY];

        if (self::is_valid_color($color))
        {
            $this->template->assign_var('HIGHLIGHTUNREADPOSTS_COLOR', $color);
        }
    }

    private static function is_valid_color($value)
    {
        return is_string($value) && preg_match(self::COLOR_PATTERN, $value) === 1;
    }
}
