<?php

/**
 * @var int $successfullEmailCount how many emails succeeded
 * @var int $failedEmailCount how many emails failed
 * @var string $additionalMessage optional extra information message
 */ ?>
<div class="container-center">
    <div class="row">
        <div id="failedemail-action-modal--resendresult" class="col-sm-12">
            <p><?= sprintf(gT('Successful emails: %s'), $successfullEmailCount) ?></p>
            <p><?= sprintf(gT('Failed emails: %s'), $failedEmailCount) ?></p>
            <?php if (!empty($additionalMessage)) : ?>
                <p class="text-danger"><?= CHtml::encode($additionalMessage) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>