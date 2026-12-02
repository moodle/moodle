<?php
namespace Aws\AppMonetization;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS App Monetization** service.
 * @method \Aws\Result archiveMetric(array $args = [])
 * @phpstan-method \Aws\Result archiveMetric(array{appId?: string, metricId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise archiveMetricAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise archiveMetricAsync(array{appId?: string, metricId?: string, ...} $args = [])
 * @method \Aws\Result archivePlan(array $args = [])
 * @phpstan-method \Aws\Result archivePlan(array{appId?: string, planId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise archivePlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise archivePlanAsync(array{appId?: string, planId?: string, ...} $args = [])
 * @method \Aws\Result cancelSubscription(array $args = [])
 * @phpstan-method \Aws\Result cancelSubscription(array{
 *     appId?: string,
 *     userId?: string,
 *     effectiveAt?: int|string|\DateTimeInterface,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelSubscriptionAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     effectiveAt?: int|string|\DateTimeInterface,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createApp(array $args = [])
 * @phpstan-method \Aws\Result createApp(array{
 *     name?: string,
 *     description?: string,
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     costTracking?: array{roleArn?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createAppAsync(array{
 *     name?: string,
 *     description?: string,
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     costTracking?: array{roleArn?: string, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result createAppPaymentRegistration(array $args = [])
 * @phpstan-method \Aws\Result createAppPaymentRegistration(array{
 *     appId?: string,
 *     legalName?: string,
 *     developerAddress?: array{
 *         street1?: string,
 *         street2?: string,
 *         city?: string,
 *         state?: string,
 *         postalCode?: string,
 *         country?: string,
 *         ...,
 *     },
 *     taxRegistrationNumber?: string,
 *     businessType?: 'INDIVIDUAL'|'REGISTERED_BUSINESS',
 *     email?: string,
 *     supportEmail?: string,
 *     displayName?: string,
 *     supportPhone?: string,
 *     invoiceLogo?: string|resource|\Psr\Http\Message\StreamInterface,
 *     taxRegistrations?: list<array{
 *         countryCode?: string,
 *         state?: string,
 *         collectionType?: string,
 *         registrationType?: 'CNPJ'|'CPF'|'FEDERAL_EIN'|'GST'|'NCID'|'NIP'|'NPWP'|'RETAIL_DELIVERY_FEE'|'SALES_USE'|'SST'|'TIN'|'VAT'|'VAT_IOSS'|'VAT_OSS',
 *         registrationId?: string,
 *         locality?: string,
 *         ...,
 *     }>,
 *     returnUrl?: string,
 *     refreshUrl?: string,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createAppPaymentRegistrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createAppPaymentRegistrationAsync(array{
 *     appId?: string,
 *     legalName?: string,
 *     developerAddress?: array{
 *         street1?: string,
 *         street2?: string,
 *         city?: string,
 *         state?: string,
 *         postalCode?: string,
 *         country?: string,
 *         ...,
 *     },
 *     taxRegistrationNumber?: string,
 *     businessType?: 'INDIVIDUAL'|'REGISTERED_BUSINESS',
 *     email?: string,
 *     supportEmail?: string,
 *     displayName?: string,
 *     supportPhone?: string,
 *     invoiceLogo?: string|resource|\Psr\Http\Message\StreamInterface,
 *     taxRegistrations?: list<array{
 *         countryCode?: string,
 *         state?: string,
 *         collectionType?: string,
 *         registrationType?: 'CNPJ'|'CPF'|'FEDERAL_EIN'|'GST'|'NCID'|'NIP'|'NPWP'|'RETAIL_DELIVERY_FEE'|'SALES_USE'|'SST'|'TIN'|'VAT'|'VAT_IOSS'|'VAT_OSS',
 *         registrationId?: string,
 *         locality?: string,
 *         ...,
 *     }>,
 *     returnUrl?: string,
 *     refreshUrl?: string,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createBillingPortalSession(array $args = [])
 * @phpstan-method \Aws\Result createBillingPortalSession(array{
 *     appId?: string,
 *     userId?: string,
 *     returnUrl?: string,
 *     refreshUrl?: string,
 *     sessionDurationSeconds?: int,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createBillingPortalSessionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createBillingPortalSessionAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     returnUrl?: string,
 *     refreshUrl?: string,
 *     sessionDurationSeconds?: int,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createMetric(array $args = [])
 * @phpstan-method \Aws\Result createMetric(array{
 *     appId?: string,
 *     name?: string,
 *     description?: string,
 *     eventType?: string,
 *     unitName?: string,
 *     definition?: array{
 *         filters?: list<array>,
 *         function?: 'COUNT'|'MAX'|'SUM',
 *         functionField?: string,
 *         groupBy?: list<string>,
 *         period?: 'MONTHLY',
 *         ...,
 *     },
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createMetricAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createMetricAsync(array{
 *     appId?: string,
 *     name?: string,
 *     description?: string,
 *     eventType?: string,
 *     unitName?: string,
 *     definition?: array{
 *         filters?: list<array>,
 *         function?: 'COUNT'|'MAX'|'SUM',
 *         functionField?: string,
 *         groupBy?: list<string>,
 *         period?: 'MONTHLY',
 *         ...,
 *     },
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createOneTimeCheckoutSession(array $args = [])
 * @phpstan-method \Aws\Result createOneTimeCheckoutSession(array{
 *     appId?: string,
 *     userId?: string,
 *     items?: list<array{oneTimePriceId?: string, quantity?: int, ...}>,
 *     returnUrl?: string,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createOneTimeCheckoutSessionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createOneTimeCheckoutSessionAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     items?: list<array{oneTimePriceId?: string, quantity?: int, ...}>,
 *     returnUrl?: string,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result createOneTimePrice(array $args = [])
 * @phpstan-method \Aws\Result createOneTimePrice(array{
 *     appId?: string,
 *     definition?: array{
 *         name?: string,
 *         price?: array{currencyCode?: string, amount?: string, ...},
 *         metricId?: string,
 *         capacity?: int,
 *         ...,
 *     },
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createOneTimePriceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createOneTimePriceAsync(array{
 *     appId?: string,
 *     definition?: array{
 *         name?: string,
 *         price?: array{currencyCode?: string, amount?: string, ...},
 *         metricId?: string,
 *         capacity?: int,
 *         ...,
 *     },
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createPlan(array $args = [])
 * @phpstan-method \Aws\Result createPlan(array{
 *     appId?: string,
 *     definition?: array{
 *         name?: string,
 *         description?: string,
 *         billingCycle?: 'ANNUAL'|'MONTHLY'|'ONE_TIME',
 *         subscriptionPrice?: array{currencyCode?: string, amount?: string, ...},
 *         includedQuotas?: array<string, array>,
 *         taxCode?: string,
 *         paymentFailurePolicy?: array{retryAttempts?: int, retryWindowDays?: int, downgradeToPlanId?: string, ...},
 *         ...,
 *     },
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPlanAsync(array{
 *     appId?: string,
 *     definition?: array{
 *         name?: string,
 *         description?: string,
 *         billingCycle?: 'ANNUAL'|'MONTHLY'|'ONE_TIME',
 *         subscriptionPrice?: array{currencyCode?: string, amount?: string, ...},
 *         includedQuotas?: array<string, array>,
 *         taxCode?: string,
 *         paymentFailurePolicy?: array{retryAttempts?: int, retryWindowDays?: int, downgradeToPlanId?: string, ...},
 *         ...,
 *     },
 *     clientToken?: string,
 *     tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createSubscriptionCheckoutSession(array $args = [])
 * @phpstan-method \Aws\Result createSubscriptionCheckoutSession(array{
 *     appId?: string,
 *     userId?: string,
 *     planId?: string,
 *     returnUrl?: string,
 *     refreshUrl?: string,
 *     sessionDurationSeconds?: int,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createSubscriptionCheckoutSessionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createSubscriptionCheckoutSessionAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     planId?: string,
 *     returnUrl?: string,
 *     refreshUrl?: string,
 *     sessionDurationSeconds?: int,
 *     clientToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteApp(array $args = [])
 * @phpstan-method \Aws\Result deleteApp(array{appId?: string, identifier?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteAppAsync(array{appId?: string, identifier?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result deleteOneTimePrice(array $args = [])
 * @phpstan-method \Aws\Result deleteOneTimePrice(array{appId?: string, oneTimePriceId?: string, clientToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteOneTimePriceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteOneTimePriceAsync(array{appId?: string, oneTimePriceId?: string, clientToken?: string, ...} $args = [])
 * @method \Aws\Result deleteThirdPartyCost(array $args = [])
 * @phpstan-method \Aws\Result deleteThirdPartyCost(array{appId?: string, costId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteThirdPartyCostAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteThirdPartyCostAsync(array{appId?: string, costId?: string, ...} $args = [])
 * @method \Aws\Result getApp(array $args = [])
 * @phpstan-method \Aws\Result getApp(array{appId?: string, identifier?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppAsync(array{appId?: string, identifier?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result getAppInfraCostSummary(array $args = [])
 * @phpstan-method \Aws\Result getAppInfraCostSummary(array{
 *     appId?: string,
 *     startedAt?: int|string|\DateTimeInterface,
 *     endedAt?: int|string|\DateTimeInterface,
 *     costType?: 'ACTUAL'|'ESTIMATE',
 *     groupBy?: 'SERVICE'|'TIME'|'USER',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppInfraCostSummaryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppInfraCostSummaryAsync(array{
 *     appId?: string,
 *     startedAt?: int|string|\DateTimeInterface,
 *     endedAt?: int|string|\DateTimeInterface,
 *     costType?: 'ACTUAL'|'ESTIMATE',
 *     groupBy?: 'SERVICE'|'TIME'|'USER',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAppPaymentRegistration(array $args = [])
 * @phpstan-method \Aws\Result getAppPaymentRegistration(array{appId?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppPaymentRegistrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppPaymentRegistrationAsync(array{appId?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result getAppRevenueSummary(array $args = [])
 * @phpstan-method \Aws\Result getAppRevenueSummary(array{
 *     appId?: string,
 *     period?: string,
 *     groupBy?: 'PLAN',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppRevenueSummaryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppRevenueSummaryAsync(array{
 *     appId?: string,
 *     period?: string,
 *     groupBy?: 'PLAN',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAppSubscriptionSummary(array $args = [])
 * @phpstan-method \Aws\Result getAppSubscriptionSummary(array{
 *     appId?: string,
 *     groupBy?: 'PLAN'|'STATUS',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppSubscriptionSummaryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppSubscriptionSummaryAsync(array{
 *     appId?: string,
 *     groupBy?: 'PLAN'|'STATUS',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getAppUsageSummary(array $args = [])
 * @phpstan-method \Aws\Result getAppUsageSummary(array{
 *     appId?: string,
 *     startedAt?: int|string|\DateTimeInterface,
 *     endedAt?: int|string|\DateTimeInterface,
 *     groupBy?: 'METRIC'|'TIME'|'USER',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getAppUsageSummaryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAppUsageSummaryAsync(array{
 *     appId?: string,
 *     startedAt?: int|string|\DateTimeInterface,
 *     endedAt?: int|string|\DateTimeInterface,
 *     groupBy?: 'METRIC'|'TIME'|'USER',
 *     filterBy?: array<string, list<string>>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getEntitlementDecision(array $args = [])
 * @phpstan-method \Aws\Result getEntitlementDecision(array{
 *     appId?: string,
 *     userId?: string,
 *     eventType?: string,
 *     scope?: 'live'|'sandbox',
 *     quantity?: string,
 *     properties?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getEntitlementDecisionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getEntitlementDecisionAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     eventType?: string,
 *     scope?: 'live'|'sandbox',
 *     quantity?: string,
 *     properties?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getMetric(array $args = [])
 * @phpstan-method \Aws\Result getMetric(array{appId?: string, metricId?: string, stage?: 'DRAFT'|'PUBLISHED', scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getMetricAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getMetricAsync(array{appId?: string, metricId?: string, stage?: 'DRAFT'|'PUBLISHED', scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result getMetricUsage(array $args = [])
 * @phpstan-method \Aws\Result getMetricUsage(array{
 *     appId?: string,
 *     userId?: string,
 *     startedAt?: int|string|\DateTimeInterface,
 *     endedAt?: int|string|\DateTimeInterface,
 *     scope?: 'live'|'sandbox',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getMetricUsageAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getMetricUsageAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     startedAt?: int|string|\DateTimeInterface,
 *     endedAt?: int|string|\DateTimeInterface,
 *     scope?: 'live'|'sandbox',
 *     maxResults?: int,
 *     nextToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result getOneTimePrice(array $args = [])
 * @phpstan-method \Aws\Result getOneTimePrice(array{appId?: string, oneTimePriceId?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getOneTimePriceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getOneTimePriceAsync(array{appId?: string, oneTimePriceId?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result getPlan(array $args = [])
 * @phpstan-method \Aws\Result getPlan(array{appId?: string, planId?: string, stage?: 'DRAFT'|'PUBLISHED', scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPlanAsync(array{appId?: string, planId?: string, stage?: 'DRAFT'|'PUBLISHED', scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result getPlanRecommendation(array $args = [])
 * @phpstan-method \Aws\Result getPlanRecommendation(array{
 *     appName?: string,
 *     segment?: 'CONSUMER'|'ENTERPRISE'|'PROSUMER',
 *     appType?: 'API_WRAPPER'|'CREATIVE'|'DAILY_WORKFLOW'|'INFRASTRUCTURE'|'PERIODIC_WORKFLOW'|'POINT_UTILITY',
 *     valueKind?: 'EXPERIENTIAL'|'PRODUCTIVITY',
 *     actions?: list<array{
 *         name?: string,
 *         unit?: string,
 *         unitCost?: float,
 *         typicalMonthlyUsage?: float,
 *         minutesSaved?: float,
 *         moneySaved?: float,
 *         valuePerUse?: float,
 *         ...,
 *     }>,
 *     hourlyRate?: float,
 *     valueShare?: float,
 *     features?: array{appScores?: array<string, float>, weights?: array<string, float>, ...},
 *     costs?: array{
 *         source?: 'ACTUALS'|'ESTIMATE'|'LIVE'|'NONE',
 *         unknown?: list<string>,
 *         fixedMonthlyCost?: float,
 *         margins?: list<float>,
 *         ...,
 *     },
 *     alternatives?: array{comparablesOptIn?: 'OPTED_IN'|'OPTED_OUT', comparables?: list<array>, outsideOptions?: list<array>, ...},
 *     market?: array{
 *         expectedUsers?: int,
 *         measuredConversion?: array{payingUsers?: int, users?: int, ...},
 *         customerTypes?: list<array>,
 *         checkoutDropOff?: array{freePlan?: float, flat?: float, perUse?: float, tiered?: float, ...},
 *         ...,
 *     },
 *     planOptions?: array{
 *         pricingModelPreference?: 'FLAT'|'PER_USE'|'PER_USE_SPLIT'|'TIERED',
 *         freeTierInclusion?: 'EXCLUDE'|'INCLUDE',
 *         maxTierInclusion?: 'EXCLUDE'|'INCLUDE',
 *         annualPlanInclusion?: 'EXCLUDE'|'INCLUDE',
 *         creditPackInclusion?: 'EXCLUDE'|'INCLUDE',
 *         planPrices?: list<array>,
 *         publishedPrice?: array{currencyCode?: string, amount?: string, ...},
 *         ...,
 *     },
 *     context?: array{
 *         nonAwsCostsNote?: string,
 *         valueBasis?: string,
 *         expectedUsersBasis?: string,
 *         usageSources?: array<string, 'ESTIMATE'|'MEASURED'>,
 *         customerTypeDescriptions?: array<string, string>,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getPlanRecommendationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPlanRecommendationAsync(array{
 *     appName?: string,
 *     segment?: 'CONSUMER'|'ENTERPRISE'|'PROSUMER',
 *     appType?: 'API_WRAPPER'|'CREATIVE'|'DAILY_WORKFLOW'|'INFRASTRUCTURE'|'PERIODIC_WORKFLOW'|'POINT_UTILITY',
 *     valueKind?: 'EXPERIENTIAL'|'PRODUCTIVITY',
 *     actions?: list<array{
 *         name?: string,
 *         unit?: string,
 *         unitCost?: float,
 *         typicalMonthlyUsage?: float,
 *         minutesSaved?: float,
 *         moneySaved?: float,
 *         valuePerUse?: float,
 *         ...,
 *     }>,
 *     hourlyRate?: float,
 *     valueShare?: float,
 *     features?: array{appScores?: array<string, float>, weights?: array<string, float>, ...},
 *     costs?: array{
 *         source?: 'ACTUALS'|'ESTIMATE'|'LIVE'|'NONE',
 *         unknown?: list<string>,
 *         fixedMonthlyCost?: float,
 *         margins?: list<float>,
 *         ...,
 *     },
 *     alternatives?: array{comparablesOptIn?: 'OPTED_IN'|'OPTED_OUT', comparables?: list<array>, outsideOptions?: list<array>, ...},
 *     market?: array{
 *         expectedUsers?: int,
 *         measuredConversion?: array{payingUsers?: int, users?: int, ...},
 *         customerTypes?: list<array>,
 *         checkoutDropOff?: array{freePlan?: float, flat?: float, perUse?: float, tiered?: float, ...},
 *         ...,
 *     },
 *     planOptions?: array{
 *         pricingModelPreference?: 'FLAT'|'PER_USE'|'PER_USE_SPLIT'|'TIERED',
 *         freeTierInclusion?: 'EXCLUDE'|'INCLUDE',
 *         maxTierInclusion?: 'EXCLUDE'|'INCLUDE',
 *         annualPlanInclusion?: 'EXCLUDE'|'INCLUDE',
 *         creditPackInclusion?: 'EXCLUDE'|'INCLUDE',
 *         planPrices?: list<array>,
 *         publishedPrice?: array{currencyCode?: string, amount?: string, ...},
 *         ...,
 *     },
 *     context?: array{
 *         nonAwsCostsNote?: string,
 *         valueBasis?: string,
 *         expectedUsersBasis?: string,
 *         usageSources?: array<string, 'ESTIMATE'|'MEASURED'>,
 *         customerTypeDescriptions?: array<string, string>,
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result getSubscription(array $args = [])
 * @phpstan-method \Aws\Result getSubscription(array{appId?: string, userId?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSubscriptionAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSubscriptionAsync(array{appId?: string, userId?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result getSubscriptionHistory(array $args = [])
 * @phpstan-method \Aws\Result getSubscriptionHistory(array{
 *     appId?: string,
 *     userId?: string,
 *     effectiveAfter?: int|string|\DateTimeInterface,
 *     effectiveBefore?: int|string|\DateTimeInterface,
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise getSubscriptionHistoryAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSubscriptionHistoryAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     effectiveAfter?: int|string|\DateTimeInterface,
 *     effectiveBefore?: int|string|\DateTimeInterface,
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result getThirdPartyCost(array $args = [])
 * @phpstan-method \Aws\Result getThirdPartyCost(array{appId?: string, costId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getThirdPartyCostAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getThirdPartyCostAsync(array{appId?: string, costId?: string, ...} $args = [])
 * @method \Aws\Result listApps(array $args = [])
 * @phpstan-method \Aws\Result listApps(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listAppsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAppsAsync(array{maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result listMetrics(array $args = [])
 * @phpstan-method \Aws\Result listMetrics(array{
 *     appId?: string,
 *     stage?: 'DRAFT'|'PUBLISHED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listMetricsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listMetricsAsync(array{
 *     appId?: string,
 *     stage?: 'DRAFT'|'PUBLISHED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listOneTimePrices(array $args = [])
 * @phpstan-method \Aws\Result listOneTimePrices(array{
 *     appId?: string,
 *     stage?: 'DRAFT'|'PUBLISHED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listOneTimePricesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listOneTimePricesAsync(array{
 *     appId?: string,
 *     stage?: 'DRAFT'|'PUBLISHED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPlans(array $args = [])
 * @phpstan-method \Aws\Result listPlans(array{
 *     appId?: string,
 *     stage?: 'DRAFT'|'PUBLISHED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPlansAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPlansAsync(array{
 *     appId?: string,
 *     stage?: 'DRAFT'|'PUBLISHED',
 *     maxResults?: int,
 *     nextToken?: string,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result listSubscriptions(array $args = [])
 * @phpstan-method \Aws\Result listSubscriptions(array{appId?: string, maxResults?: int, nextToken?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listSubscriptionsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listSubscriptionsAsync(array{appId?: string, maxResults?: int, nextToken?: string, scope?: 'live'|'sandbox', ...} $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{resourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{resourceArn?: string, ...} $args = [])
 * @method \Aws\Result listThirdPartyCosts(array $args = [])
 * @phpstan-method \Aws\Result listThirdPartyCosts(array{appId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listThirdPartyCostsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listThirdPartyCostsAsync(array{appId?: string, maxResults?: int, nextToken?: string, ...} $args = [])
 * @method \Aws\Result publishDraft(array $args = [])
 * @phpstan-method \Aws\Result publishDraft(array{appId?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise publishDraftAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise publishDraftAsync(array{appId?: string, ...} $args = [])
 * @method \Aws\Result putAwsServiceEvent(array $args = [])
 * @phpstan-method \Aws\Result putAwsServiceEvent(array{
 *     appId?: string,
 *     clientToken?: string,
 *     userId?: string,
 *     service?: string,
 *     operation?: string,
 *     quantity?: string,
 *     timestamp?: int|string|\DateTimeInterface,
 *     awsRegion?: string,
 *     properties?: array<string, string>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putAwsServiceEventAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putAwsServiceEventAsync(array{
 *     appId?: string,
 *     clientToken?: string,
 *     userId?: string,
 *     service?: string,
 *     operation?: string,
 *     quantity?: string,
 *     timestamp?: int|string|\DateTimeInterface,
 *     awsRegion?: string,
 *     properties?: array<string, string>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result putCustomCharges(array $args = [])
 * @phpstan-method \Aws\Result putCustomCharges(array{
 *     appId?: string,
 *     userId?: string,
 *     charges?: list<array{
 *         chargeId?: string,
 *         description?: string,
 *         amount?: string,
 *         currency?: string,
 *         metricId?: string,
 *         taxCode?: string,
 *         ...,
 *     }>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putCustomChargesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putCustomChargesAsync(array{
 *     appId?: string,
 *     userId?: string,
 *     charges?: list<array{
 *         chargeId?: string,
 *         description?: string,
 *         amount?: string,
 *         currency?: string,
 *         metricId?: string,
 *         taxCode?: string,
 *         ...,
 *     }>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result putEvent(array $args = [])
 * @phpstan-method \Aws\Result putEvent(array{
 *     appId?: string,
 *     clientToken?: string,
 *     userId?: string,
 *     eventType?: string,
 *     quantity?: string,
 *     timestamp?: int|string|\DateTimeInterface,
 *     properties?: array<string, string>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putEventAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putEventAsync(array{
 *     appId?: string,
 *     clientToken?: string,
 *     userId?: string,
 *     eventType?: string,
 *     quantity?: string,
 *     timestamp?: int|string|\DateTimeInterface,
 *     properties?: array<string, string>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result putThirdPartyCost(array $args = [])
 * @phpstan-method \Aws\Result putThirdPartyCost(array{
 *     appId?: string,
 *     costId?: string,
 *     label?: string,
 *     amount?: string,
 *     frequency?: 'MONTHLY',
 *     currency?: 'USD',
 *     description?: string,
 *     effectiveFrom?: string,
 *     effectiveTo?: string,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise putThirdPartyCostAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putThirdPartyCostAsync(array{
 *     appId?: string,
 *     costId?: string,
 *     label?: string,
 *     amount?: string,
 *     frequency?: 'MONTHLY',
 *     currency?: 'USD',
 *     description?: string,
 *     effectiveFrom?: string,
 *     effectiveTo?: string,
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{resourceArn?: string, tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{resourceArn?: string, tagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateApp(array $args = [])
 * @phpstan-method \Aws\Result updateApp(array{
 *     appId?: string,
 *     name?: string,
 *     description?: string,
 *     identifier?: string,
 *     scope?: 'live'|'sandbox',
 *     costTracking?: array{roleArn?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAppAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAppAsync(array{
 *     appId?: string,
 *     name?: string,
 *     description?: string,
 *     identifier?: string,
 *     scope?: 'live'|'sandbox',
 *     costTracking?: array{roleArn?: string, ...},
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateAppPaymentRegistration(array $args = [])
 * @phpstan-method \Aws\Result updateAppPaymentRegistration(array{
 *     appId?: string,
 *     paymentRegistrationId?: string,
 *     legalName?: string,
 *     developerAddress?: array{
 *         street1?: string,
 *         street2?: string,
 *         city?: string,
 *         state?: string,
 *         postalCode?: string,
 *         country?: string,
 *         ...,
 *     },
 *     taxRegistrationNumber?: string,
 *     email?: string,
 *     supportEmail?: string,
 *     displayName?: string,
 *     supportPhone?: string,
 *     invoiceLogo?: string|resource|\Psr\Http\Message\StreamInterface,
 *     taxRegistrations?: list<array{
 *         countryCode?: string,
 *         state?: string,
 *         collectionType?: string,
 *         registrationType?: 'CNPJ'|'CPF'|'FEDERAL_EIN'|'GST'|'NCID'|'NIP'|'NPWP'|'RETAIL_DELIVERY_FEE'|'SALES_USE'|'SST'|'TIN'|'VAT'|'VAT_IOSS'|'VAT_OSS',
 *         registrationId?: string,
 *         locality?: string,
 *         ...,
 *     }>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAppPaymentRegistrationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAppPaymentRegistrationAsync(array{
 *     appId?: string,
 *     paymentRegistrationId?: string,
 *     legalName?: string,
 *     developerAddress?: array{
 *         street1?: string,
 *         street2?: string,
 *         city?: string,
 *         state?: string,
 *         postalCode?: string,
 *         country?: string,
 *         ...,
 *     },
 *     taxRegistrationNumber?: string,
 *     email?: string,
 *     supportEmail?: string,
 *     displayName?: string,
 *     supportPhone?: string,
 *     invoiceLogo?: string|resource|\Psr\Http\Message\StreamInterface,
 *     taxRegistrations?: list<array{
 *         countryCode?: string,
 *         state?: string,
 *         collectionType?: string,
 *         registrationType?: 'CNPJ'|'CPF'|'FEDERAL_EIN'|'GST'|'NCID'|'NIP'|'NPWP'|'RETAIL_DELIVERY_FEE'|'SALES_USE'|'SST'|'TIN'|'VAT'|'VAT_IOSS'|'VAT_OSS',
 *         registrationId?: string,
 *         locality?: string,
 *         ...,
 *     }>,
 *     scope?: 'live'|'sandbox',
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateMetric(array $args = [])
 * @phpstan-method \Aws\Result updateMetric(array{
 *     appId?: string,
 *     metricId?: string,
 *     name?: string,
 *     description?: string,
 *     eventType?: string,
 *     unitName?: string,
 *     definition?: array{
 *         filters?: list<array>,
 *         function?: 'COUNT'|'MAX'|'SUM',
 *         functionField?: string,
 *         groupBy?: list<string>,
 *         period?: 'MONTHLY',
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateMetricAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateMetricAsync(array{
 *     appId?: string,
 *     metricId?: string,
 *     name?: string,
 *     description?: string,
 *     eventType?: string,
 *     unitName?: string,
 *     definition?: array{
 *         filters?: list<array>,
 *         function?: 'COUNT'|'MAX'|'SUM',
 *         functionField?: string,
 *         groupBy?: list<string>,
 *         period?: 'MONTHLY',
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \Aws\Result updateOneTimePrice(array $args = [])
 * @phpstan-method \Aws\Result updateOneTimePrice(array{
 *     appId?: string,
 *     oneTimePriceId?: string,
 *     definition?: array{
 *         name?: string,
 *         price?: array{currencyCode?: string, amount?: string, ...},
 *         metricId?: string,
 *         capacity?: int,
 *         ...,
 *     },
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateOneTimePriceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateOneTimePriceAsync(array{
 *     appId?: string,
 *     oneTimePriceId?: string,
 *     definition?: array{
 *         name?: string,
 *         price?: array{currencyCode?: string, amount?: string, ...},
 *         metricId?: string,
 *         capacity?: int,
 *         ...,
 *     },
 *     clientToken?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result updatePlan(array $args = [])
 * @phpstan-method \Aws\Result updatePlan(array{
 *     appId?: string,
 *     planId?: string,
 *     definition?: array{
 *         name?: string,
 *         description?: string,
 *         billingCycle?: 'ANNUAL'|'MONTHLY'|'ONE_TIME',
 *         subscriptionPrice?: array{currencyCode?: string, amount?: string, ...},
 *         includedQuotas?: array<string, array>,
 *         taxCode?: string,
 *         paymentFailurePolicy?: array{retryAttempts?: int, retryWindowDays?: int, downgradeToPlanId?: string, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updatePlanAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updatePlanAsync(array{
 *     appId?: string,
 *     planId?: string,
 *     definition?: array{
 *         name?: string,
 *         description?: string,
 *         billingCycle?: 'ANNUAL'|'MONTHLY'|'ONE_TIME',
 *         subscriptionPrice?: array{currencyCode?: string, amount?: string, ...},
 *         includedQuotas?: array<string, array>,
 *         taxCode?: string,
 *         paymentFailurePolicy?: array{retryAttempts?: int, retryWindowDays?: int, downgradeToPlanId?: string, ...},
 *         ...,
 *     },
 *     ...,
 * } $args = [])
 */
class AppMonetizationClient extends AwsClient {}
