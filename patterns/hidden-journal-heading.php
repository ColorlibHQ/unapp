<?php
/**
 * Title: Starter journal title
 * Slug: unapp/hidden-journal-heading
 * Inserter: no
 * Categories: query
 * Keywords: journal
 * Viewport Width: 1400
 * Description: The blog title for the selected starter.
 *
 * @package Unapp
 */

?>
<?php echo unapp_journal_heading( unapp_starter_journal() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the block builder. ?>
