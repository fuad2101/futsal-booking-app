use Guzzlehttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Arr;
use Illumininate\Support\Facades\Log;

class UserServiceClient
{
    protected Client $httpClient;

    public function __construct()
    {
        $this->httpClient = new Client([
            'base_uri' => config('services.user_service.base_uri'),
            'timeout'  => 5.0,
        ]);
    }

    /**
     * Fetch user details by user ID.
     *
     * @param int $userId
     * @return array|null
     */
    public function getUserDetails(int $userId): ?array
    {
        try {
            $response = $this->httpClient->get("/users/{$userId}");
            $data = json_decode($response->getBody()->getContents(), true);
            return Arr::get($data, 'user', null);
        } catch (GuzzleException $e) {
            Log::error("Failed to fetch user details for user ID {$userId}: " . $e->getMessage());
            return null;
        }
    }
}

