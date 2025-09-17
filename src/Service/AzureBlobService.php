<?php
namespace App\Service;

use MicrosoftAzure\Storage\Blob\BlobRestProxy;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class AzureBlobService
{
    private $blobClient;

    public function __construct(string $connectionString)
    {
        $this->blobClient = BlobRestProxy::createBlobService($connectionString);
    }

    public function uploadFile(UploadedFile $file, string $container): string
    {
        $blobName = uniqid() . '-' . $file->getClientOriginalName();
        $this->blobClient->createBlockBlob($container, $blobName, fopen($file->getPathname(), 'r'));
        return "https://youraccount.blob.core.windows.net/$container/$blobName";
    }
}
