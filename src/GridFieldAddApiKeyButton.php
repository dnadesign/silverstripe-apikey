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
     * Place the button in the specified fragment.
     *
     * @return array<string, string>
     */
    public function getHTMLFragments($gridField)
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

    /**
     * @return array<string>
     */
    public function getActions($gridField)
    {
        return ['addApiKey'];
    }

    public function handleAction(GridField $gridField, $actionName, $arguments, $data)
    {
        if ($actionName === 'addapikey') {
            MemberApiKey::createKey($gridField->getForm()->getRecord()->ID);
        }
    }
}
