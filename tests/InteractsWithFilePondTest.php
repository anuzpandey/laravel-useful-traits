<?php

use AnuzPandey\LaravelUsefulTraits\Concerns\InteractsWithFilePond;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->tmp = sys_get_temp_dir().'/filepond-test-'.uniqid();
    $this->base = $this->tmp.'/storage/tmp';
    File::ensureDirectoryExists($this->base.'/abc123');
    File::put($this->base.'/abc123/photo.jpg', 'image');
    File::put($this->tmp.'/storage/secret.env', 'APP_KEY=secret');

    $this->model = new class
    {
        public array $added = [];

        public function addMedia(string $path): object
        {
            $this->added[] = $path;

            return new class
            {
                public function toMediaCollection(string $key): void {}
            };
        }
    };

    $base = $this->base;
    $this->uploader = new class($base)
    {
        use InteractsWithFilePond;

        public function __construct(private string $base) {}

        protected function filePondTemporaryPath(): string
        {
            return $this->base;
        }
    };
});

afterEach(fn () => File::deleteDirectory($this->tmp));

it('adds a valid temporary upload and removes its folder', function () {
    $this->uploader->uploadFilePondRequestFiles(
        ['file' => json_encode(['folder' => 'abc123', 'file_name' => 'photo.jpg'])], 'file', $this->model
    );

    expect($this->model->added)->toBe([realpath($this->tmp).'/storage/tmp/abc123/photo.jpg'])
        ->and(File::isDirectory($this->base.'/abc123'))->toBeFalse()
        ->and(File::isDirectory($this->base))->toBeTrue();
});

it('rejects path traversal and malformed references', function (array $payload) {
    expect(fn () => $this->uploader->uploadFilePondRequestFiles(
        ['file' => json_encode($payload)], 'file', $this->model
    ))->toThrow(JsonException::class, 'Invalid FilePond file reference.');

    expect($this->model->added)->toBe([])
        ->and(File::exists($this->tmp.'/storage/secret.env'))->toBeTrue()
        ->and(File::exists($this->base.'/abc123/photo.jpg'))->toBeTrue();
})->with([
    'folder traversal' => [['folder' => '../../', 'file_name' => 'secret.env']],
    'parent folder' => [['folder' => '..', 'file_name' => 'secret.env']],
    'file name traversal' => [['folder' => 'abc123', 'file_name' => '../../secret.env']],
    'backslash in file name' => [['folder' => 'abc123', 'file_name' => '..\\secret.env']],
    'absolute folder' => [['folder' => '/etc', 'file_name' => 'passwd']],
    'missing folder' => [['file_name' => 'photo.jpg']],
    'non-string folder' => [['folder' => ['abc123'], 'file_name' => 'photo.jpg']],
    'missing file' => [['folder' => 'abc123', 'file_name' => 'nope.jpg']],
    'dot file name' => [['folder' => 'abc123', 'file_name' => '..']],
]);
