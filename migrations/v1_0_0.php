<?php

namespace wolfsblvt\highlightunreadposts\migrations;

class v1_0_0 extends \phpbb\db\migration\migration
{
    public function update_data()
    {
        return [
            ['config.add', ['wolfsblvt.highlightunreadposts.color', '#669933']],
        ];
    }
}
