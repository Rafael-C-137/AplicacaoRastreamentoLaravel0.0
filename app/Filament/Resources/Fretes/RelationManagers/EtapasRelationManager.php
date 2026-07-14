<?php

namespace App\Filament\Resources\Fretes\RelationManagers;

use App\Filament\Resources\Fretes\FreteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class EtapasRelationManager extends RelationManager
{
    protected static string $relationship = 'etapas';

    protected static ?string $relatedResource = FreteResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
