<?php

namespace Sminnee\ApiKey;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldDetailForm;
use SilverStripe\Forms\GridField\GridFieldEditButton;

/**
 * Adds API key management UI to Member CMS fields.
 * Automatically scaffolds a GridField for managing API keys.
 */
class ApiKeyMemberExtension extends Extension
{
    private static array $has_many = [
        'ApiKeys' => MemberApiKey::class,
    ];

    /**
     * Customise the API key GridField in the CMS.
     * Removes unnecessary components and adds a custom "Create API Key" button.
     */
    protected function updateCMSFields(FieldList $fields): void
    {
        $grid = $fields->dataFieldByName('ApiKeys');
        if (!$grid) {
            return;
        }

        $gridConfig = $grid->getConfig();

        // Simplify view
        $gridConfig->removeComponentsByType(GridFieldAddExistingAutocompleter::class);
        $gridConfig->removeComponentsByType(GridFieldDetailForm::class);
        $gridConfig->removeComponentsByType(GridFieldEditButton::class);

        // Better add key button
        $gridConfig->removeComponentsByType(GridFieldAddNewButton::class);
        $gridConfig->addComponent(new GridFieldAddApiKeyButton('buttons-before-left'));

        // Replace unlink with a real delete
        $gridConfig->removeComponentsByType(GridFieldDeleteAction::class);
        $gridConfig->addComponent(new GridFieldDeleteAction());
    }
}
