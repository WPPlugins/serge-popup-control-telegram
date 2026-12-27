<?php

namespace PopupControl\Admin;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Renders the "All Popups" overview table. Popups can be created either
 * via the Telegram bot's `/popup` command (see
 * /docs/telegram-connection-architecture.md) or right here in wp-admin,
 * using the "New Popup" button (a simple title + description form,
 * mirroring the Telegram Mini App's own minimal editor). This page also
 * lets the admin enable/disable or permanently delete an existing popup.
 */
class PopupListPage
{
    /**
     * @param array<int, array<string, mixed>> $popups
     */
    public static function render(array $popups): void
    {
        $new_popup_url = admin_url('admin.php?page=popup-control-new');
        ?>
        <div class="wrap popup-control-wrap">
            <h1 class="wp-heading-inline"><?php esc_html_e('Popups', 'serge-popup-control-telegram'); ?></h1>
            <a href="<?php echo esc_url($new_popup_url); ?>" class="page-title-action"><?php esc_html_e('New Popup', 'serge-popup-control-telegram'); ?></a>
            <hr class="wp-header-end" />
            <?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only UI flag; no action is performed based on it. ?>
            <?php if (!empty($_GET['created'])) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>
                        <?php esc_html_e('Your popup is live.', 'serge-popup-control-telegram'); ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener"><?php esc_html_e('View it on your website', 'serge-popup-control-telegram'); ?></a>
                    </p>
                </div>
            <?php endif; ?>
            <p class="description">
                <?php esc_html_e('One popup is shown on your website at a time. Enabling a popup switches the others off.', 'serge-popup-control-telegram'); ?>
            </p>

            <?php if (empty($popups)) : ?>
                <p>
                    <?php
                    printf(
                        /* translators: %s: link to the New Popup page */
                        esc_html__('No popups yet. %s to create your first one.', 'serge-popup-control-telegram'),
                        '<a href="' . esc_url($new_popup_url) . '">' . esc_html__('Click here', 'serge-popup-control-telegram') . '</a>'
                    );
                    ?>
                </p>
            <?php else : ?>
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Title', 'serge-popup-control-telegram'); ?></th>
                            <th><?php esc_html_e('Description', 'serge-popup-control-telegram'); ?></th>
                            <th><?php esc_html_e('Status', 'serge-popup-control-telegram'); ?></th>
                            <th><?php esc_html_e('Show until', 'serge-popup-control-telegram'); ?></th>
                            <th><?php esc_html_e('Updated', 'serge-popup-control-telegram'); ?></th>
                            <th><?php esc_html_e('Action', 'serge-popup-control-telegram'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($popups as $popup) :
                            $id = (int) ($popup['id'] ?? 0);
                            $status = $popup['status'] ?? '';
                            $is_active = $status === 'active';
                            $content = json_decode((string) ($popup['content'] ?? ''), true);
                            $description = is_array($content) && isset($content['body']) ? (string) $content['body'] : '';
                            $edit_url = admin_url('admin.php?page=popup-control-edit&id=' . $id);
                            $toggle_url = wp_nonce_url(
                                admin_url('admin-post.php?action=popup_control_toggle_popup&id=' . $id),
                                'popup_control_toggle_popup_' . $id
                            );
                            $delete_url = wp_nonce_url(
                                admin_url('admin-post.php?action=popup_control_delete_popup&id=' . $id),
                                'popup_control_delete_popup_' . $id
                            );
                            ?>
                            <tr>
                                <td><?php echo esc_html($popup['title'] ?? ''); ?></td>
                                <td><?php echo esc_html(wp_trim_words($description, 25)); ?></td>
                                <td><?php echo $is_active
                                    ? esc_html__('Active', 'serge-popup-control-telegram')
                                    : esc_html__('Inactive', 'serge-popup-control-telegram'); ?></td>
                                <td><?php echo !empty($popup['disable_at'])
                                    ? esc_html(get_date_from_gmt($popup['disable_at'], (string) get_option('date_format')))
                                    : '&ndash;'; ?></td>
                                <td><?php echo esc_html($popup['updated_at'] ?? ''); ?></td>
                                <td>
                                    <a href="<?php echo esc_url($edit_url); ?>" class="button button-small">
                                        <?php esc_html_e('Edit', 'serge-popup-control-telegram'); ?>
                                    </a>
                                    <a href="<?php echo esc_url($toggle_url); ?>" class="button button-small">
                                        <?php echo $is_active
                                            ? esc_html__('Disable', 'serge-popup-control-telegram')
                                            : esc_html__('Enable', 'serge-popup-control-telegram'); ?>
                                    </a>
                                    <a
                                        href="<?php echo esc_url($delete_url); ?>"
                                        class="button button-small"
                                        onclick="return confirm('<?php echo esc_js(__('Delete this popup permanently? This cannot be undone.', 'serge-popup-control-telegram')); ?>');"
                                    >
                                        <?php esc_html_e('Delete', 'serge-popup-control-telegram'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }
}

