<?php

namespace HomeSide\NativeUi\Support;

use HomeSide\NativeUi\Components\Feedback\ConfirmDialog;
use HomeSide\NativeUi\Components\Feedback\EmptyState;
use HomeSide\NativeUi\Components\Feedback\ErrorState;
use HomeSide\NativeUi\Components\Feedback\ImagePreview;
use HomeSide\NativeUi\Components\Feedback\LoadingState;
use HomeSide\NativeUi\Components\Feedback\Skeleton;
use HomeSide\NativeUi\Components\Feedback\Spinner;
use HomeSide\NativeUi\Components\Feedback\StatusBanner;
use HomeSide\NativeUi\Components\Feedback\Toast;
use HomeSide\NativeUi\Components\Finance\BalanceCard;
use HomeSide\NativeUi\Components\Finance\ExpenseRow;
use HomeSide\NativeUi\Components\Finance\SplitPersonRow;
use HomeSide\NativeUi\Components\Forms\AttachmentRow;
use HomeSide\NativeUi\Components\Forms\CheckboxRow;
use HomeSide\NativeUi\Components\Forms\ColorPicker;
use HomeSide\NativeUi\Components\Forms\DateField;
use HomeSide\NativeUi\Components\Forms\Field;
use HomeSide\NativeUi\Components\Forms\IconPicker;
use HomeSide\NativeUi\Components\Forms\MultiSelect;
use HomeSide\NativeUi\Components\Forms\SearchBar;
use HomeSide\NativeUi\Components\Forms\SelectField;
use HomeSide\NativeUi\Components\Forms\Stepper;
use HomeSide\NativeUi\Components\Forms\Toggle;
use HomeSide\NativeUi\Components\Foundation\AccordionHeader;
use HomeSide\NativeUi\Components\Foundation\Avatar;
use HomeSide\NativeUi\Components\Foundation\Badge;
use HomeSide\NativeUi\Components\Foundation\Button;
use HomeSide\NativeUi\Components\Foundation\Card;
use HomeSide\NativeUi\Components\Foundation\IconButton;
use HomeSide\NativeUi\Components\Foundation\Progress;
use HomeSide\NativeUi\Components\Foundation\SectionHeader;
use HomeSide\NativeUi\Components\Foundation\Separator;
use HomeSide\NativeUi\Components\Foundation\TagChip;
use HomeSide\NativeUi\Components\Foundation\Text;
use HomeSide\NativeUi\Components\Household\HouseholdCard;
use HomeSide\NativeUi\Components\Household\InvitationRow;
use HomeSide\NativeUi\Components\Household\MemberRow;
use HomeSide\NativeUi\Components\Household\SettingRow;
use HomeSide\NativeUi\Components\Navigation\BottomActions;
use HomeSide\NativeUi\Components\Navigation\Dropdown;
use HomeSide\NativeUi\Components\Navigation\DropdownMenu;
use HomeSide\NativeUi\Components\Navigation\SegmentedTabs;
use HomeSide\NativeUi\Components\Navigation\SheetHeader;
use HomeSide\NativeUi\Components\Navigation\WizardStepper;
use HomeSide\NativeUi\Components\Recipes\IngredientRow;
use HomeSide\NativeUi\Components\Recipes\RecipeCard;
use HomeSide\NativeUi\Components\Recipes\RecipeStepCard;
use HomeSide\NativeUi\Components\Recipes\TimerDisplay;
use HomeSide\NativeUi\Components\Shopping\CategoryHeader;
use HomeSide\NativeUi\Components\Shopping\ListCard;
use HomeSide\NativeUi\Components\Shopping\ProductRow;
use HomeSide\NativeUi\Components\Shopping\ProductTile;
use HomeSide\NativeUi\Components\Shopping\RecentProductChip;
use HomeSide\NativeUi\Components\Shopping\ShoppingListCard;

/**
 * Canonical list of registered EDGE composite (Level A) components.
 *
 * The service provider registers exactly this map; a test keeps the list, the
 * component classes and the documented catalog in sync.
 */
final class Components
{
    /** @return array<string, class-string> */
    public static function map(): array
    {
        return [
            'hs-text' => Text::class,
            'hs-button' => Button::class,
            'hs-avatar' => Avatar::class,
            'hs-badge' => Badge::class,
            'hs-card' => Card::class,
            'hs-icon-button' => IconButton::class,
            'hs-section-header' => SectionHeader::class,
            'hs-separator' => Separator::class,
            'hs-progress' => Progress::class,
            'hs-empty-state' => EmptyState::class,
            'hs-loading-state' => LoadingState::class,
            'hs-skeleton' => Skeleton::class,
            'hs-spinner' => Spinner::class,
            'hs-error-state' => ErrorState::class,
            'hs-search-bar' => SearchBar::class,
            'hs-field' => Field::class,
            'hs-select-field' => SelectField::class,
            'hs-multiselect' => MultiSelect::class,
            'hs-toggle' => Toggle::class,
            'hs-segmented-tabs' => SegmentedTabs::class,
            'hs-toast' => Toast::class,
            'hs-confirm-dialog' => ConfirmDialog::class,
            'hs-checkbox-row' => CheckboxRow::class,
            'hs-stepper' => Stepper::class,
            'hs-color-picker' => ColorPicker::class,
            'hs-date-field' => DateField::class,
            'hs-wizard-stepper' => WizardStepper::class,
            'hs-accordion-header' => AccordionHeader::class,
            'hs-dropdown' => Dropdown::class,
            'hs-dropdown-menu' => DropdownMenu::class,
            'hs-recipe-card' => RecipeCard::class,
            'hs-category-header' => CategoryHeader::class,
            'hs-shopping-list-card' => ShoppingListCard::class,
            'hs-recent-product-chip' => RecentProductChip::class,
            'hs-list-card' => ListCard::class,
            'hs-product-tile' => ProductTile::class,
            'hs-product-row' => ProductRow::class,
            'hs-tag-chip' => TagChip::class,
            'hs-status-banner' => StatusBanner::class,
            'hs-image-preview' => ImagePreview::class,
            'hs-bottom-actions' => BottomActions::class,
            'hs-sheet-header' => SheetHeader::class,
            'hs-attachment-row' => AttachmentRow::class,
            'hs-icon-picker' => IconPicker::class,
            'hs-ingredient-row' => IngredientRow::class,
            'hs-recipe-step-card' => RecipeStepCard::class,
            'hs-timer-display' => TimerDisplay::class,
            'hs-expense-row' => ExpenseRow::class,
            'hs-balance-card' => BalanceCard::class,
            'hs-split-person-row' => SplitPersonRow::class,
            'hs-household-card' => HouseholdCard::class,
            'hs-member-row' => MemberRow::class,
            'hs-setting-row' => SettingRow::class,
            'hs-invitation-row' => InvitationRow::class,
        ];
    }
}
