<?php

namespace Npostnik\NorefererExceptions\Frontend\Typolink;

use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Http\ApplicationType;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\Typolink\LinkResultInterface;

class LinkFactory extends \TYPO3\CMS\Frontend\Typolink\LinkFactory
{

    #[\Override]
    protected function addSecurityRelValues(LinkResultInterface $linkResult): LinkResultInterface
    {
        $target = (string)($linkResult->getTarget() ?: $linkResult->getAttribute('data-window-target'));
        if (in_array($target, ['', null, '_self', '_parent', '_top'], true) || $this->isInternalUrl($linkResult->getUrl())) {
            return $linkResult;
        }

        if (ApplicationType::fromRequest($GLOBALS['TYPO3_REQUEST'])->isFrontend()) {
            // compare url with affiliated sites in site configuration
            /** @var Site $currentSite */
            $currentSite = $this->siteFinder->getSiteByPageId($GLOBALS['TYPO3_REQUEST']->getAttribute('frontend.page.information')->getId());

            if(array_key_exists('affiliatedSites', $currentSite->getConfiguration())) {
                $affiliatedSites = $currentSite->getConfiguration()['affiliatedSites'];
                $host = parse_url((string) $linkResult->getAttribute('href'), PHP_URL_HOST);
                if(in_array($host, $affiliatedSites)) {
                    return $linkResult;
                }
            }
        }

        $relAttributeValue = 'noreferrer';
        if ($linkResult->getAttribute('rel') !== null) {
            $existingAttributeValue = $linkResult->getAttribute('rel');
            $relAttributeValue = implode(' ', array_unique(array_merge(
                [$relAttributeValue],
                GeneralUtility::trimExplode(' ', $existingAttributeValue)
            )));
        }
        return $linkResult->withAttribute('rel', $relAttributeValue);
    }

}
