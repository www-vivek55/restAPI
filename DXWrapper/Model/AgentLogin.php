<?php


namespace Lifecell\DXWrapper\Model;

use Lifecell\DXWrapper\Api\AgentLoginRepositoryInterface;
use Magento\Framework\Exception\AuthenticationException;
use Magento\User\Model\UserFactory;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Lifecell\Diagnostic\Helper\Data as DataHelper;
use Magento\Framework\Controller\Result\JsonFactory;

class AgentLogin implements AgentLoginRepositoryInterface
{
    const DIAGNOSTIC_BS_CODES_AGENT_ENABLE = "diagnostic_test/bs_code_b2bid_configurations/agent_enable";

    /**
     * @var UserFactory
     */
    protected $userFactory;

    /**
     * @var EncryptorInterface
     */
    protected $encryptor;

    /**
     * @var DataHelper
     */
    protected $dataHelper;

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @var JsonFactory
     */
    protected $jsonFactory;
    /**
     * AgentLoginByPhone constructor.
     *
     * @param UserFactory $userFactory
     * @param EncryptorInterface $encryptor
     * @param DataHelper $dataHelper
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        UserFactory $userFactory,
        EncryptorInterface $encryptor,
        DataHelper $dataHelper,
        ScopeConfigInterface $scopeConfig,
        JsonFactory $jsonFactory
    ) {
        $this->userFactory = $userFactory;
        $this->encryptor = $encryptor;
        $this->dataHelper = $dataHelper;
        $this->scopeConfig = $scopeConfig;
        $this->jsonFactory = $jsonFactory;
    }

    public function loginByPhone1($phone, $password)
    {
        $returnArray = [
            "token" => "generated_token_here",
            "role" => "agent",
            "message" => "Login successful",
            "success" => true,
            "error" => false,
            "agent_data" => [
                "id" => 1,
                "name" => "John Doe",
                "email" => "agent@example.com",
                "phone" => $phone
            ]
        ];

        /*$result = $this->jsonFactory->create();
        $result->setData($returnArray);*/
        $returnData = json_encode($returnArray);
        return $returnData;

        exit();
        //echo $phone."--------sdflhsdfhksdjf----".$password;
        $user = $this->userFactory->create()->getCollection()
            ->addFieldToFilter('phone_number', $phone)
            ->getFirstItem();
        if (!$user || !$user->getId()) {
            return  [
                'token' => "",
                'role' => "",
                'message'=> 'Invalid phone number.',
                'success'=> "false",
                'error'=>"true",
                'agent_data' => []
            ];
        }
       /* exit();
        $customer = $this->customerCollectionFactory->create()
            ->addAttributeToSelect('*')
            ->addAttributeToFilter('phone', $phone)
            ->getFirstItem();

        if (!$customer->getId()) {
            return [
                "success" => false,
                "message" => "Agent not found",
                "error"   => true
            ];
        }

        try {
            $this->customerAccountManagement->authenticate(
                $customer->getEmail(),
                $password
            );
        } catch (\Exception $e) {
            return [
                "success" => false,
                "message" => "Invalid password",
                "error"   => true
            ];
        }

        $token = $this->tokenFactory->create()->createCustomerToken($customer->getId());
        return [
            "token"   => $token,
            "role"    => "agent",
            "message" => "Login successful",
            "success" => true,
            "error"   => false,
            "agent_data" => [
                "id"    => $customer->getId(),
                "name"  => $customer->getFirstname() . ' ' . $customer->getLastname(),
                "email" => $customer->getEmail(),
                "phone" => $phone
            ]
        ];*/
    }

    public function loginByPhone($phone, $password)
    {
        echo "dsfjhsdkjfskd"; exit();
    }
}
