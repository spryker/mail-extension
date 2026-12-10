<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MailExtension\Dependency\Plugin;

use Generated\Shared\Transfer\MailTransfer;

/**
 * Use this plugin to send a mail of the mail types it owns instead of the mail provider plugins.
 */
interface MailSendStrategyPluginInterface
{
    /**
     * Specification:
     * - Receives the `MailTransfer` as the caller passed it, before any mail type builder plugin runs.
     * - Returns true when the plugin sends this mail instead of the mail type builder plugins and the mail provider plugins.
     *
     * @api
     */
    public function isApplicable(MailTransfer $mailTransfer): bool;

    /**
     * Specification:
     * - Receives the `MailTransfer` as the caller passed it: the mail type builder plugins are not called for it.
     * - Receives no default sender: `MailTransfer.sender` is set only when the caller set it.
     * - Sends the mail; the mail provider plugins are not called for it.
     * - Sets `MailTransfer.mailResponse.isSuccess` to false when the mail is not sent.
     *
     * @api
     */
    public function sendMail(MailTransfer $mailTransfer): void;
}
