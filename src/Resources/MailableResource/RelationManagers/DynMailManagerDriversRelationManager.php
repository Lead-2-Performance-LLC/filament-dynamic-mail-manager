<?php

namespace Yebor974\FilamentDynMailManager\Resources\MailableResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Mail;
use Yebor974\FilamentDynMailManager\Mail\SendTestEmail;

class DynMailManagerDriversRelationManager extends RelationManager
{
    protected static string $relationship = 'dynMailManagerMailers';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament-dyn-mail-manager::dyn-mail-manager.plural-label');
    }

    public static function getModelLabel(): string
    {
        return __('filament-dyn-mail-manager::dyn-mail-manager.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-dyn-mail-manager::dyn-mail-manager.plural-label');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('mailer')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.mailer'))
                    ->options(
                        collect(config('filament-dyn-mail-manager.mailers'))
                            ->keys()
                            ->mapWithKeys(function ($item) {
                                return [$item => Lang::has('filament-dyn-mail-manager::dyn-mail-manager.mailers.' . $item) ? __('filament-dyn-mail-manager::dyn-mail-manager.mailers.' . $item) : $item];
                            })
                            ->toArray()
                    )
                    ->required()
                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('config.service', $state ? config("filament-dyn-mail-manager.mailers.$state", []) : []))
                    ->live(),
                Forms\Components\TextInput::make('name')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.name'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\KeyValue::make('config.from')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.config.from'))
                    ->default(['name' => null, 'address' => null])
                    ->required()
                    ->editableKeys(false)
                    ->addable(false)
                    ->deletable(false),
                Forms\Components\KeyValue::make('config.reply_to')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.config.reply_to'))
                    ->default(['name' => null, 'address' => null])
                    ->required()
                    ->editableKeys(false)
                    ->addable(false)
                    ->deletable(false),
                Forms\Components\KeyValue::make('config.service')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.config.service'))
                    ->required()
                    ->hidden(fn(Forms\Get $get) => !$get('mailer'))
            ])
            ->columns(1);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('filament-dyn-mail-manager::dyn-mail-manager.plural-label'))
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.name'))
                    ->description(fn(Model $record): string => $record->slug)
                    ->searchable(),
                Tables\Columns\TextColumn::make('mailer')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.mailer.mailer'))
                    ->formatStateUsing(fn(?string $state) => Lang::has('filament-dyn-mail-manager::dyn-mail-manager.mailers.' . $state) ? __('filament-dyn-mail-manager::dyn-mail-manager.mailers.' . $state) : $state),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('SendTestEmailAction')
                    ->label(__('filament-dyn-mail-manager::dyn-mail-manager.actions.send-test-email-action.label'))
                    ->icon('heroicon-o-paper-airplane')
                    ->form([
                        Forms\Components\TextInput::make('email')
                            ->label(__('filament-dyn-mail-manager::dyn-mail-manager.actions.send-test-email-action.email'))
                            ->required()
                            ->email()
                    ])
                    ->action(function (Model $record, array $data) {
                        Mail::mailer($record->slug)
                            ->to($data['email'])
                            ->send(new SendTestEmail());

                        Notification::make()
                            ->title(__('filament-dyn-mail-manager::dyn-mail-manager.actions.send-test-email-action.notification.title'))
                            ->body(__('filament-dyn-mail-manager::dyn-mail-manager.actions.send-test-email-action.notification.body'))
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
