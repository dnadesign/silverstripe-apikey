<?php

namespace Sminnee\ApiKey;

use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridField_ActionProvider;
use SilverStripe\Forms\GridField\GridField_FormAction;
use SilverStripe\Forms\GridField\GridField_HTMLProvider;

/**
 * Adds the API key creation button to a GridField.
 *
 * @package forms
 * @subpackage fields-gridfield
 */
class GridFieldAddApiKeyButton implements GridField_HTMLProvider, GridField_ActionProvider
{
    /**
     * Fragment to write the button to
     */
    protected string $targetFragment;

    /**
     * @param string $targetFragment The HTML fragment to write the button into
     */
    public function __construct(string $targetFragment = 'after')
    {
        $this->targetFragment = $targetFragment;
    }

    /**
     * Place the export button in a <p> tag below the field
     */
    public function getHTMLFragments(GridField $gridField): array
    {
        $button = new GridField_FormAction(
            $gridField,
            'addapikey',
            _t('GridFieldAddApiKeyButton.CREATE_API_KEY', 'Create API Key'),
            'addapikey',
            null
        );
        $button->addExtraClass('btn btn-primary font-icon-plus');

        return [
            $this->targetFragment => $button->Field(),
        ];
    }

    public function getActions(GridField $gridField): array
    {
        return ['addApiKey'];
    }

    public function handleAction(GridField $gridField, string $actionName, array $arguments, array $data): void
    {
        if ($actionName === 'addapikey') {
            MemberApiKey::createKey($gridField->getForm()->getRecord()->ID);
        }
    }
}
