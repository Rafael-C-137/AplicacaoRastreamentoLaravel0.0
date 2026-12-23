<?php
namespace App\Filament\Resources\FreteResource\RelationManagers;
use App\Enums\FreteStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
class EtapasRelationManager extends RelationManager
{
    protected static string $relationship = 'etapas';
    protected static ?string $title = 'Etapas';
    public ?string $novoStatus = null;
    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('descricao')->label('Descrição')->required()->maxLength(255),
            Forms\Components\Select::make('tipo_etapa')->label('Novo status do frete')
                ->options(collect(FreteStatus::cases())->mapWithKeys(fn ($c) => [$c->name => $c->value]))
                ->helperText('Ao criar a etapa, o status do frete é atualizado.'),
        ]);
    }
    public function table(Table $table): Table
    {
        return $table->recordTitleAttribute('descricao')
            ->columns([Tables\Columns\TextColumn::make('descricao')->label('Descrição'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i')])
            ->headerActions([Tables\Actions\CreateAction::make()
                ->mutateFormDataBeforeCreate(function (array $data): array {
                    $this->novoStatus = $data['tipo_etapa'] ?? null;
                    unset($data['tipo_etapa']);
                    return $data;
                })
                ->after(function (): void {
                    if (! empty($this->novoStatus)) {
                        $this->getOwnerRecord()->update(['status' => FreteStatus::fromName($this->novoStatus)]);
                    }
                })])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
