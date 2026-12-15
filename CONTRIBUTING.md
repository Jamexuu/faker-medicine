# Contributing to Faker Medicine

Thank you for considering contributing to **jamexuu/faker-medicine**! Contributions—from bug fixes and new Faker methods to expanding the INN medicine dataset—are welcome.

## Local Development Setup

1. Fork the repository on GitHub and clone your fork:
   ```bash
   git clone https://github.com/<your-username>/faker-medicine.git
   cd faker-medicine
   ```
2. Install dependencies (requires PHP 8.1+ and Composer):
   ```bash
   composer install
   ```
3. Run the test suite to verify your setup:
   ```bash
   composer test
   ```

## Guidelines for Adding Medicines to `MedicineDataset`

To keep this package **legally safe and clinically coherent** for everyone:

- **Use non-proprietary INN generic names only** (e.g., `Paracetamol`, `Amoxicillin`, `Metformin`), sourced from public references such as the WHO Model List of Essential Medicines or openFDA.
- **No commercial brand names or real manufacturers.** Brand stems (`brand_stem`) and manufacturer entries must remain strictly fictional to avoid trademark issues.
- **No scraped descriptions or monographs** from commercial medical websites.
- **Keep presentations clinically coherent:** Every entry in `presentations` must pair a realistic `form`, `strength`, `route`, and `packaging` that actually belong together.
- **Include an accurate WHO ATC code** matching `/^[A-Z]\d{2}[A-Z]{2}(\d{2})?$/`.

## Code Style & Testing

- All PHP files must use `declare(strict_types=1);` and follow PSR-12 / Laravel Pint formatting.
- Format your code before committing:
  ```bash
  composer format
  ```
- Verify code style and all tests pass:
  ```bash
  composer lint
  composer test
  ```
- Include PHPUnit tests in `tests/` for any new provider method, bug fix, or Laravel integration change.

## Submitting a Pull Request

1. Create a descriptive branch from `main` (e.g., `feat/add-pediatric-medicines` or `fix/expiry-date-range`).
2. Keep commits focused and clear.
3. Open a pull request against `main` and complete the PR checklist.
