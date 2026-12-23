<?php
namespace App\Filament\Resources\FreteResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
class EtapasRelationManager extends RelationManager
{
    protected static string $relationship = 'etapas';
    protected static ?string $title = 'Etapas';
    public function form(Form $form): Form
    {
        return $form->schema([Forms\Components\TextInput::make('descricao')->label('Descrição')->required()->maxLength(255)]);
    }
    public function table(Table $table): Table
    {
        return $table->recordTitleAttribute('descricao')
            ->columns([Tables\Columns\TextColumn::make('descricao')->label('Descrição'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i')])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
