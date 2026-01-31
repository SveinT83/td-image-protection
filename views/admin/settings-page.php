<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap">
    <h1>SA Image Protection</h1>

    <form method="post" action="options.php">
        <?php settings_fields('saip_settings'); ?>

        <table class="form-table">
            <tr>
                <th>Melding i popup</th>
                <td>
                    <textarea name="saip_message" rows="4" style="width:100%;">
                        <?php echo esc_textarea(
                            get_option('saip_message', 'Bildene kan ikke lastes ned. Ta kontakt for bruk.')
                        ); ?>
                    </textarea>
                </td>
            </tr>

            <tr>
                <th>Lenke til side</th>
                <td>
                    <?php wp_dropdown_pages([
                        'name' => 'saip_page_id',
                        'selected' => get_option('saip_page_id'),
                        'show_option_none' => 'Velg side'
                    ]); ?>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>
</div>

