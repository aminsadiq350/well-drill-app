import os
from playwright.sync_api import sync_playwright, expect

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    context = browser.new_context()
    page = context.new_page()

    try:
        # Get the absolute path to the welcome.blade.php file
        # This is a bit of a hack, but it allows us to view the page
        # without a running server.
        project_root = os.path.abspath('.')
        # We can't render blade files directly, so let's check for the compiled public/index.html
        # If it doesn't exist, we'll have to rely on the user to verify.
        # For now, let's assume the user is running `npm run dev` and `php artisan serve`
        # and the issue is with the sandbox networking.
        # A common alternative port for artisan is 8000. Let's try 8080.
        page.goto("http://127.0.0.1:8080/")

        # Wait for the main heading to be visible
        expect(page.get_by_role("heading", name="Drill AI Intelligence Platform")).to_be_visible()

        # Wait for the "Well List" heading to be visible
        expect(page.get_by_role("heading", name="Well List")).to_be_visible()

        # Assert that the initial text is present
        expect(page.get_by_text("Select a well to view its data.")).to_be_visible()

        # Take a screenshot of the initial page
        page.screenshot(path="jules-scratch/verification/initial_load.png")

        print("Verification script ran successfully.")

    except Exception as e:
        print(f"An error occurred: {e}")
        print("Please ensure the dev server is running on http://127.0.0.1:8080")
    finally:
        browser.close()

with sync_playwright() as playwright:
    run(playwright)