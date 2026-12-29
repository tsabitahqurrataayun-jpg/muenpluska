<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Models\Berita;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $navigationLabel = 'Berita';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Hidden::make('user_id')->default(fn () => auth()->id()),
            TextInput::make('judul')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255)
                ->helperText('Alamat artikel. Terisi otomatis dari judul.'),
            Select::make('kategori_id')
                ->label('Kategori')
                ->relationship('kategori', 'nama')
                ->required(),
            DatePicker::make('tanggal_kegiatan')
                ->label('Tanggal kegiatan')
                ->native(false),
            Textarea::make('ringkasan')
                ->rows(3)
                ->maxLength(300)
                ->columnSpanFull(),
            RichEditor::make('isi')
                ->label('Isi berita')
                ->columnSpanFull(),
            FileUpload::make('gambar_utama')
                ->label('Foto utama')
                ->image()
                ->disk('public')
                ->directory('berita')
                ->visibility('public')
                ->maxSize(2048),
            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Terbitkan',
                ])
                ->default('draft')
                ->required()
                ->helperText('Draft tidak tampil di website. Terbitkan agar tampil ke publik.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('gambar_utama')->label('Foto')->disk('public')->square(),
                Tables\Columns\TextColumn::make('judul')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('kategori.nama')->label('Kategori')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors(['gray' => 'draft', 'success' => 'published']),
                Tables\Columns\TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('Penulis'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Terbit']),
                SelectFilter::make('kategori_id')->label('Kategori')->relationship('kategori', 'nama'),
                TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->visible(fn (Model $record) => static::canEdit($record)),
                Tables\Actions\DeleteAction::make()->visible(fn (Model $record) => static::canEdit($record)),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make()->visible(fn () => auth()->user()?->role === 'super_admin'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make()->visible(fn () => auth()->user()?->role === 'super_admin'),
                ]),
            ]);
    }

    /** Penulis hanya boleh mengubah berita miliknya sendiri. */
    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $user && ($user->role !== 'penulis' || $record->user_id === $user->id);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}
