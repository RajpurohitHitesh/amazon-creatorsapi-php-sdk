# Changelog

## 1.3.0 - 2026-12-01

- Update to Amazon's Creators API PHP SDK 1.3.0.
- Require a request body and `partnerTag` for `SearchItems`, following the upstream API contract.
- Include the upstream feed/report routing fields and the new `FeedType` and `ReportType` models.
- Preserve this Composer package's v3 LWA bearer-token compatibility from 1.2.0; v2 Cognito credentials retain their version suffix.
- Report the SDK version consistently in the user-agent and debug output.
- Validate a missing `partnerTag` without passing null to string validation functions.
- Restore the Composer package name and infer the package version from release tags.
- Check supported PHP versions 8.1 through 8.5 in CI.
